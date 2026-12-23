<?php

namespace App\Http\Controllers;

use App\Http\Requests\MonitoringStorageKimiaStoreRequest;
use App\Http\Requests\MonitoringStorageKimiaUpdateRequest;
use App\Http\Requests\ProductionBatchRequest;
use App\Models\MonitoringPasteurisasi;
use App\Models\MonitoringStorageKimia;
use App\Models\MonitoringStorageKimiaAnalysis;
use App\Models\MonitoringStorageKimiaRelation;
use App\Models\MonitoringStorageMaster;
use App\Models\MonitoringStorageMikro;
use App\Models\MonitoringStorageMikroAnalysis;
use App\Models\MonitoringStorageSample;
use App\Models\ProductionBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;

class MonitoringStorageKimiaController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = ProductionBatch::with('monitoringStorageKimia')
                ->orderBy('date', 'desc');

            if ($request->has('start_date') && $request->start_date != '') {
                $query->whereDate('date', '>=', $request->start_date);
            }

            if ($request->has('end_date') && $request->end_date != '') {
                $query->whereDate('date', '<=', $request->end_date);
            }

            $monitoringStorageKimia = $query->get();

            if ($request->has('status') && $request->status != '') {
                if ($request->status == 'complete') {
                    $monitoringStorageKimia = $monitoringStorageKimia->filter(function ($batch) {
                        return $batch->isMonitoringStorageKimiaComplete();
                    });
                } elseif ($request->status == 'progress') {
                    $monitoringStorageKimia = $monitoringStorageKimia->filter(function ($batch) {
                        return !$batch->isMonitoringStorageKimiaComplete();
                    });
                }
            }

            $monitoringStorageKimia = $monitoringStorageKimia->sortBy(function ($batch) {
                return ($batch->isMonitoringStorageKimiaComplete()) ? 1 : 0;
            })->values();

            $userRole = strtolower(trim(auth()->user()->role ?? ''));
            $canManage = in_array($userRole, ['foreman', 'supervisor', 'head of dapartement', 'head of department', 'dept head'], true);

            return DataTables::of($monitoringStorageKimia)
                ->addIndexColumn()
                ->addColumn('status', function ($data) {
                    $isComplete = $data->isMonitoringStorageKimiaComplete();
                    $icon = $isComplete ? '✅' : '⌛';
                    $text = $isComplete ? 'Complete' : 'Progress';

                    return '<span>' . $icon . ' ' . $text . '</span>';
                })
                ->addColumn('detail', function ($data) {
                    $showUrl = route('monitoring-storage-kimia.show', ['id' => $data->id]);

                    return '
                    <a href="' . $showUrl . '" class="btn btn-sm btn-info" title="Lihat Detail">
                        <i class="mdi mdi-eye"></i>
                    </a>
                ';
                })
                ->addColumn('action', function ($data) use ($canManage) {
                    if (!$canManage) {
                        return '';
                    }

                    return '
                    <button class="btn btn-sm btn-warning me-1" id="btnEdit" data-id="' . $data->id . '">
                       <span class="mdi mdi-pencil"></span> Edit
                    </button>
                    <button class="btn btn-sm btn-danger" id="btnDelete" data-id="' . $data->id . '">
                        <span class="mdi mdi-trash-can"></span> Hapus
                    </button>
                ';
                })
                ->rawColumns(['status', 'detail', 'action'])
                ->make(true);
        }
        return view('app.monitoring_storage_kimia.index');
    }

    public function edit($id)
    {
        $userRole = strtolower(trim(auth()->user()->role ?? ''));
        if (!in_array($userRole, ['foreman', 'supervisor', 'head of dapartement', 'head of department', 'dept head'], true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki hak akses untuk mengubah data ini.',
            ], 403);
        }

        try {
            $data = ProductionBatch::find($id);

            if (!$data) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data tidak ditemukan.',
                ], 404);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan, silakan coba lagi.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(ProductionBatchRequest $request)
    {
        $userRole = strtolower(trim(auth()->user()->role ?? ''));
        if (!in_array($userRole, ['foreman', 'supervisor', 'head of dapartement', 'head of department', 'dept head'], true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki hak akses untuk mengubah data ini.',
            ], 403);
        }

        try {
            $data = [
                'po_number' => $request->po_number,
                'variant' => $request->variant,
                'date' => $request->date,
                'batch_range' => $request->batch_range,
                'description' => $request->description,
            ];

            ProductionBatch::updateOrCreate(
                ['id' => $request->id],
                $data
            );

            return response()->json([
                'status'  => 'success',
                'message' => 'Data berhasil disimpan.',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Error occurred, please try again.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Request $request)
    {
        $userRole = strtolower(trim(auth()->user()->role ?? ''));
        if (!in_array($userRole, ['foreman', 'supervisor', 'head of dapartement', 'head of department', 'dept head'], true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki hak akses untuk menghapus data ini.',
            ], 403);
        }

        try {
            $data = ProductionBatch::find($request->id);

            if ($data) {
                $data->delete();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Data berhasil dihapus.',
                ], 201);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error occurred, please try againrred',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $productionBatch = ProductionBatch::with([
            'monitoringStorageMasters.samples.kimiaAnalysis',
            'monitoringStorageMasters.samples.mikroAnalysis',
            'monitoringStorageMasters.samples.additionalBatches',
            'MonitoringStorageKimia' => fn($query) => $query->with('additionalBatches'),
            'monitoringStorageMikro',
        ])->findOrFail($id);

        $all = $this->getPasteurisasiBatchesForProductionBatches([$productionBatch->id], $productionBatch->po_number);

        $expandToNumbers = function (?string $str) {
            $str = trim((string)$str);
            if ($str === '') {
                return [];
            }
            if (preg_match('/^\s*(\d+)\s*-\s*(\d+)\s*$/', $str, $m)) {
                return range((int)$m[1], (int)$m[2]);
            }
            if (strpos($str, '-') !== false) {
                $parts = array_filter(array_map('trim', explode('-', $str)), fn($p) => $p !== '');
                return array_map(fn($p) => (int) filter_var($p, FILTER_SANITIZE_NUMBER_INT), $parts);
            }
            return [(int) filter_var($str, FILTER_SANITIZE_NUMBER_INT)];
        };

        $grouped = $all->groupBy(function ($item) {
            $splitKe = (int) ($item->split_ke ?? 1);
            return trim((string) $item->batch_range) . '|' . $splitKe;
        });
        $rawBatchGroups = [];

        foreach ($grouped as $groupKey => $items) {
            $chosen = $items->sortByDesc(
                fn($item) =>
                is_numeric($item->revisi) ? (int)$item->revisi : 0
            )->first();

            if (! $chosen) continue;

            $fullStringParts = [];
            $numbers = [];

            $mainNums = $expandToNumbers($chosen->batch_range);
            $numbers = array_merge($numbers, $mainNums);
            $fullStringParts[] = $chosen->batch_range;

            $relatedBatches = is_array($chosen->additional_batches ?? null)
                ? $chosen->additional_batches
                : DB::table('monitoring_pasteurisasi_relations')
                    ->where('monitoring_pasteurisasi_id', $chosen->id)
                    ->pluck('batch')
                    ->toArray();

            foreach ($relatedBatches as $relRange) {
                $relRange = trim((string)$relRange);
                if ($relRange === '') continue;
                $relNums = $expandToNumbers($relRange);
                $numbers = array_merge($numbers, $relNums);
                $fullStringParts[] = $relRange;
            }

            $numbers = array_values(array_unique($numbers));
            sort($numbers, SORT_NUMERIC);

            $effectiveVolume = $chosen->volume_after_cooling ?? $chosen->volume;
            $splitKe = (int) ($chosen->split_ke ?? 1);
            $bStr = implode('-', $fullStringParts);
            $optKey = $bStr . '|' . $splitKe . '|' . ($chosen->id ?? 0);

            $rawBatchGroups[] = [
                'option_key' => $optKey,
                'string' => $bStr,
                'split_ke' => $splitKe,
                'monitoring_pasteurisasi_id' => $chosen->id ?? null,
                'numbers' => $numbers,
                'nomor_blending' => $chosen->nomor_blending,
                'volume' => $effectiveVolume,
                'storage' => $chosen->storage,
            ];
        }

        $splitCountByBatchString = [];
        foreach ($rawBatchGroups as $grp) {
            $splitCountByBatchString[$grp['string']] = ($splitCountByBatchString[$grp['string']] ?? 0) + 1;
        }

        $allSampleTypes = ['Awal', 'Outlet', 'Tengah', 'Akhir', 'Inlet', 'After Drain'];

        $getMatchingStorageEntries = function (array $grp) use ($productionBatch, $splitCountByBatchString) {
            $bStr = $grp['string'];
            $mpId = $grp['monitoring_pasteurisasi_id'] ?? null;
            $storage = $grp['storage'] ?? null;
            $splitKe = (int) ($grp['split_ke'] ?? 1);
            $isSplitBatch = ($splitCountByBatchString[$bStr] ?? 1) > 1 || $splitKe > 1;

            return $productionBatch->MonitoringStorageKimia->filter(function ($entry) use ($bStr, $mpId, $storage, $splitKe, $isSplitBatch) {
                if (!empty($entry->monitoring_pasteurisasi_id) && !empty($mpId)) {
                    return (int) $entry->monitoring_pasteurisasi_id === (int) $mpId;
                }
                if (trim((string) $entry->batch_range) !== trim((string) $bStr)) {
                    return false;
                }
                if ($isSplitBatch) {
                    if (!empty($entry->storage) && !empty($storage)) {
                        return trim((string) $entry->storage) === trim((string) $storage);
                    }
                    return $splitKe === 1;
                }
                return true;
            });
        };

        $candidates = [];
        foreach ($rawBatchGroups as $grp) {
            if (empty($grp['numbers'])) {
                continue;
            }

            $matchingEntries = $getMatchingStorageEntries($grp);
            $latestForGroup = $matchingEntries->sortByDesc('id')->first();
            $needsAfterDrain = $latestForGroup
                && $latestForGroup->disposition === 'Drain'
                && !(bool) $latestForGroup->not_standard;

            $usedSamples = $matchingEntries
                ->pluck('jenis_sampel')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            if ($needsAfterDrain) {
                $usedSamples = array_values(array_filter($usedSamples, fn($s) => $s !== 'After Drain'));
            }

            if ($needsAfterDrain || count($usedSamples) < count($allSampleTypes)) {
                $grp['used_samples'] = $usedSamples;
                $grp['needs_after_drain'] = $needsAfterDrain;
                $candidates[] = $grp;
            }
        }

        $finalCandidates = [];
        foreach ($candidates as $i => $cand) {
            $isSubset = false;
            foreach ($candidates as $j => $other) {
                if ($i === $j) continue;
                if ((int) $cand['split_ke'] !== (int) $other['split_ke']) continue;
                if (
                    empty(array_diff($cand['numbers'], $other['numbers']))
                    && count($cand['numbers']) < count($other['numbers'])
                ) {
                    $isSubset = true;
                    break;
                }
            }
            if (! $isSubset) {
                $finalCandidates[] = $cand;
            }
        }

        $filteredBatchGroups = array_map(fn($g) => $g['option_key'], $finalCandidates);

        $findMasterForCandidate = function (array $cand) use ($productionBatch) {
            $bStr = trim((string) $cand['string']);
            $mpId = $cand['monitoring_pasteurisasi_id'] ?? null;
            $splitKe = (int) ($cand['split_ke'] ?? 1);
            $storage = trim((string) ($cand['storage'] ?? ''));

            if (!empty($mpId)) {
                $byMp = $productionBatch->monitoringStorageMasters
                    ->first(fn($m) => (int) ($m->monitoring_pasteurisasi_id ?? 0) === (int) $mpId);
                if ($byMp) return $byMp;
            }

            return $productionBatch->monitoringStorageMasters->first(function ($m) use ($bStr, $splitKe, $storage) {
                if (trim((string) $m->batch_range) !== $bStr) return false;
                if ((int) ($m->split_ke ?? 1) !== $splitKe) return false;
                if ($storage !== '' && !empty($m->storage) && trim((string) $m->storage) !== $storage) return false;
                return true;
            });
        };

        $batchDetailsMap = [];
        $newMasterBatchGroups = [];
        $masterOptionKeyMap = [];

        foreach ($finalCandidates as $cand) {
            $optKey = $cand['option_key'];
            $bStr = $cand['string'];
            $splitKe = (int) ($cand['split_ke'] ?? 1);
            $isSplitBatch = ($splitCountByBatchString[$bStr] ?? 1) > 1 || $splitKe > 1;
            $label = $isSplitBatch
                ? ($bStr . ' — STK ' . $splitKe . (!empty($cand['storage']) ? ' (' . $cand['storage'] . ')' : ''))
                : $bStr;

            $existingMaster = $findMasterForCandidate($cand);
            $hasMaster = $existingMaster !== null;

            if ($hasMaster) {
                $masterOptionKeyMap[$existingMaster->id] = $optKey;
            } else {
                $newMasterBatchGroups[] = $optKey;
            }

            $batchDetailsMap[$optKey] = [
                'option_key' => $optKey,
                'batch_range' => $bStr,
                'label' => $label,
                'split_ke' => $splitKe,
                'has_master' => $hasMaster,
                'master_id' => $existingMaster?->id,
                'monitoring_pasteurisasi_id' => $cand['monitoring_pasteurisasi_id'],
                'nomor_blending' => $cand['nomor_blending'] ?? null,
                'volume' => $cand['volume'] ? number_format((float)$cand['volume'], 2, ',', '') : null,
                'storage' => $cand['storage'] ?? null,
                'used_samples' => $cand['used_samples'] ?? [],
                'needs_after_drain' => (bool) ($cand['needs_after_drain'] ?? false),
            ];
        }

        // Pastikan Master yang sudah ada (mis. data lama yang belum match PRD API) tetap punya tombol "+ Tambah Sampel" selama masih ada slot jenis sampel
        foreach ($productionBatch->monitoringStorageMasters as $master) {
            if (isset($masterOptionKeyMap[$master->id])) {
                continue;
            }

            $samples = $master->samples;
            $latest = $samples->sortByDesc('id')->first();
            $needsAfterDrain = $latest
                && $latest->kimiaAnalysis?->disposition === 'Drain'
                && !(bool) $latest->not_standard;

            $usedSamples = $samples->pluck('jenis_sampel')->filter()->unique()->values()->toArray();
            if ($needsAfterDrain) {
                $usedSamples = array_values(array_filter($usedSamples, fn($s) => $s !== 'After Drain'));
            }

            if ($needsAfterDrain || count($usedSamples) < count($allSampleTypes)) {
                $splitKe = (int) ($master->split_ke ?? 1);
                $optKey = 'master|' . $master->id;
                $hasSplitSibling = $productionBatch->monitoringStorageMasters->where('batch_range', $master->batch_range)->count() > 1 || $splitKe > 1;
                $label = $hasSplitSibling
                    ? ($master->batch_range . ' — STK ' . $splitKe . (!empty($master->storage) ? ' (' . $master->storage . ')' : ''))
                    : $master->batch_range;

                $masterOptionKeyMap[$master->id] = $optKey;
                $batchDetailsMap[$optKey] = [
                    'option_key' => $optKey,
                    'batch_range' => $master->batch_range,
                    'label' => $label,
                    'split_ke' => $splitKe,
                    'has_master' => true,
                    'master_id' => $master->id,
                    'monitoring_pasteurisasi_id' => $master->monitoring_pasteurisasi_id,
                    'nomor_blending' => $master->nomor_blending,
                    'volume' => $master->volume ? number_format((float)$master->volume, 2, ',', '') : null,
                    'storage' => $master->storage,
                    'used_samples' => $usedSamples,
                    'needs_after_drain' => $needsAfterDrain,
                ];
            }
        }

        foreach ($productionBatch->MonitoringStorageKimia as $data) {
            $data->has_relation = $data->additionalBatches && $data->additionalBatches->isNotEmpty();
            $data->related_batches = $data->has_relation
                ? $data->additionalBatches->pluck('batch')->implode(', ')
                : null;

            foreach ($data->additionalBatches as $addBatch) {
                $po = ProductionBatch::find($addBatch->production_batch_id);
                $addBatch->po_number = $po->po_number ?? null;
            }
        }

        return view('app.monitoring_storage_kimia.show', compact(
            'productionBatch',
            'filteredBatchGroups',
            'newMasterBatchGroups',
            'masterOptionKeyMap',
            'batchDetailsMap'
        ));
    }

    public function getBatchData(Request $request)
    {
        try {
            $request->validate([
                'production_batch_id' => 'required|integer',
                'batch_range' => 'required|string',
            ]);

            $productionBatchId = $request->production_batch_id;
            $batchRangeRaw = $request->batch_range;

            // Ambil dua angka pertama dari batch_range (contoh: "7-8-5-6-9-10" → "7-8")
            $parts = array_filter(explode('-', $batchRangeRaw), 'is_numeric');
            $batchRange = implode('-', array_slice($parts, 0, 2));

            $productionBatch = ProductionBatch::find($productionBatchId);
            $pasteurisasiList = $this->getPasteurisasiBatchesForProductionBatches(
                [$productionBatchId],
                $productionBatch?->po_number
            );

            $monitoringPasteurisasi = $this->findMatchingPasteurisasiItem($pasteurisasiList, $batchRangeRaw, $batchRange);

            if (!$monitoringPasteurisasi) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data monitoring pasteurisasi tidak ditemukan untuk batch ini.',
                ], 404);
            }

            $latestForBatch = MonitoringStorageKimia::where('production_batch_id', $productionBatchId)
                ->where('batch_range', $batchRangeRaw)
                ->orderByDesc('id')
                ->first();

            $needsAfterDrain = $latestForBatch
                && $latestForBatch->disposition === 'Drain'
                && !(bool) $latestForBatch->not_standard;

            $usedSamples = MonitoringStorageKimia::where('production_batch_id', $productionBatchId)
                ->where('batch_range', $batchRangeRaw)
                ->pluck('jenis_sampel')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            if ($needsAfterDrain) {
                $usedSamples = array_values(array_filter($usedSamples, fn($s) => $s !== 'After Drain'));
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil dimuat.',
                'data' => [
                    'nomor_blending' => $monitoringPasteurisasi->nomor_blending ?? null,
                    'volume_after_cooling' => $monitoringPasteurisasi->volume_after_cooling ?? $monitoringPasteurisasi->volume ?? null,
                    'storage' => $monitoringPasteurisasi->storage ?? null,
                    'batch_range' => $monitoringPasteurisasi->batch_range ?? $batchRange,
                    'used_samples' => $usedSamples,
                    'needs_after_drain' => $needsAfterDrain,
                ]
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function store(MonitoringStorageKimiaStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $mpId = $request->filled('monitoring_pasteurisasi_id')
                ? (int) $request->monitoring_pasteurisasi_id
                : null;

            // 1. Ambil volume dari request, atau fallback otomatis dari Monitoring Pasteurisasi (PRD/lokal)
            $volume = $request->volume;
            $splitKe = 1;
            $pasteurisasi = null;

            $parts = array_filter(explode('-', $request->batch_range), 'is_numeric');
            $batchRange = implode('-', array_slice($parts, 0, 2));

            $productionBatch = ProductionBatch::find($request->production_batch_id);
            $pasteurisasiList = $this->getPasteurisasiBatchesForProductionBatches(
                [$request->production_batch_id],
                $productionBatch?->po_number
            );
            $pasteurisasi = $mpId
                ? $pasteurisasiList->first(fn($item) => (int) ($item->id ?? 0) === $mpId)
                : null;
            if (!$pasteurisasi) {
                $pasteurisasi = $this->findMatchingPasteurisasiItem($pasteurisasiList, $request->batch_range, $batchRange);
            }

            if ($pasteurisasi) {
                $splitKe = (int) ($pasteurisasi->split_ke ?? 1);
                if (empty($volume)) {
                    $volume = $pasteurisasi->volume_after_cooling ?? $pasteurisasi->volume ?? null;
                }
                if (!$mpId && !empty($pasteurisasi->id)) {
                    $mpId = (int) $pasteurisasi->id;
                }
            }

            // 2. Cari atau buat 1 Master Batch Storage (1 baris per batch / per STK)
            $masterQuery = MonitoringStorageMaster::where('production_batch_id', $request->production_batch_id);
            if ($mpId) {
                $master = (clone $masterQuery)
                    ->where('monitoring_pasteurisasi_id', $mpId)
                    ->first();

                if (!$master) {
                    $master = (clone $masterQuery)
                        ->whereNull('monitoring_pasteurisasi_id')
                        ->where('batch_range', $request->batch_range)
                        ->when($request->filled('storage'), fn($q) => $q->where('storage', $request->storage))
                        ->first();
                }
            } else {
                $master = (clone $masterQuery)
                    ->where('batch_range', $request->batch_range)
                    ->where('split_ke', $splitKe)
                    ->when($request->filled('storage'), fn($q) => $q->where('storage', $request->storage))
                    ->first();
            }

            if (!$master) {
                $master = MonitoringStorageMaster::create([
                    'production_batch_id' => $request->production_batch_id,
                    'monitoring_pasteurisasi_id' => $mpId,
                    'batch_range' => $request->batch_range,
                    'split_ke' => $splitKe,
                    'nomor_blending' => $request->nomor_blending,
                    'storage' => $request->storage,
                    'volume' => $volume,
                ]);
            } else {
                $master->update([
                    'monitoring_pasteurisasi_id' => $master->monitoring_pasteurisasi_id ?: $mpId,
                    'nomor_blending' => $request->nomor_blending ?: $master->nomor_blending,
                    'storage' => $request->storage ?: $master->storage,
                    'volume' => $volume !== null && $volume !== '' ? $volume : $master->volume,
                    'split_ke' => $splitKe ?: $master->split_ke,
                ]);
            }

            // 3. Cek duplikasi jenis sampel & resampling After Drain pada Master ini
            $latestSampleForMaster = MonitoringStorageSample::with('kimiaAnalysis')
                ->where('monitoring_storage_master_id', $master->id)
                ->orderByDesc('id')
                ->first();

            $isAfterDrainResampling = $request->jenis_sampel === 'After Drain'
                && $latestSampleForMaster
                && $latestSampleForMaster->kimiaAnalysis?->disposition === 'Drain'
                && !(bool) $latestSampleForMaster->not_standard;

            $exists = MonitoringStorageSample::where('monitoring_storage_master_id', $master->id)
                ->where('jenis_sampel', $request->jenis_sampel)
                ->exists();

            if ($exists && !$isAfterDrainResampling) {
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'Batch ' . $request->batch_range . ($master->storage ? ' (' . $master->storage . ')' : '') . ' dengan Jenis Sampel "' . $request->jenis_sampel . '" sudah digunakan untuk Production Batch ini.',
                ], 409);
            }

            $revisiNumber = null;
            if ($isAfterDrainResampling) {
                $lastRev = MonitoringStorageSample::where('monitoring_storage_master_id', $master->id)->max('revisi');
                $revisiNumber = is_null($lastRev) ? 1 : ((int) $lastRev + 1);
            }

            // 4. Buat 1 Sampel baru merujuk ke Master
            $sample = MonitoringStorageSample::create([
                'monitoring_storage_master_id' => $master->id,
                'jenis_sampel' => $request->jenis_sampel,
                'revisi' => $revisiNumber,
                'is_adjustment' => false,
                'not_standard' => false,
            ]);

            // 5. Buat record Analisa Kimia & Analisa Mikro awal (kosong) yang merujuk ke Sampel ini
            MonitoringStorageKimiaAnalysis::create([
                'monitoring_storage_sample_id' => $sample->id,
            ]);

            MonitoringStorageMikroAnalysis::create([
                'monitoring_storage_sample_id' => $sample->id,
            ]);

            DB::commit();

            // 6. Sync segera ke PRD agar OP PRD langsung mendapat trigger Input Volume Masuk STK / Drain Wajib
            $syncPayload = [
                'id' => $sample->id,
                'production_batch_id' => $master->production_batch_id,
                'monitoring_pasteurisasi_id' => $master->monitoring_pasteurisasi_id,
                'batch_range' => $master->batch_range,
                'nomor_blending' => $master->nomor_blending,
                'volume' => $master->volume,
                'storage' => $master->storage,
                'jenis_sampel' => $sample->jenis_sampel,
                'revisi' => $sample->revisi,
                'status' => null,
                'disposition' => null,
                'disposition_remark' => null,
                'is_adjustment' => false,
                'not_standard' => false,
            ];

            $prdSynced = false;
            try {
                $prodUrl = rtrim(env('PRODUCTION_URL', 'http://127.0.0.1:8001/'), '/');
                $syncRes = Http::timeout(3)->post("{$prodUrl}/api/monitoring-storage-kimia", $syncPayload);
                $prdSynced = $syncRes->successful();
                if (!$prdSynced) {
                    Log::warning('Sync Monitoring Storage Kimia ke PRD gagal: ' . $syncRes->body());
                }
            } catch (\Throwable $syncEx) {
                Log::warning('Gagal menghubungi API PRD saat store Monitoring Storage Kimia: ' . $syncEx->getMessage());
            }

            if (!$prdSynced) {
                try {
                    DB::table('production.monitoring_storage_kimia')->updateOrInsert(
                        ['id' => $sample->id],
                        $syncPayload + ['created_at' => now(), 'updated_at' => now()]
                    );
                } catch (\Throwable $dbEx) {
                    // abaikan jika DB PRD terpisah server
                }
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Data berhasil disimpan.',
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan, silakan coba lagi.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getLastRevisi(Request $request)
    {
        $request->validate([
            'production_batch_id' => 'required|integer|exists:production_batches,id',
            'batch_range' => 'required|string',
            'id' => 'nullable|integer|exists:monitoring_storage_kimia,id',
        ]);

        $currentRecord = null;
        if (!empty($request->id)) {
            $currentRecord = MonitoringStorageKimia::find($request->id);
        }

        $lastRevisi = MonitoringStorageKimia::where('production_batch_id', $request->production_batch_id)
            ->where('batch_range', $request->batch_range)
            ->max('revisi');

        // Jika belum ada, revisi dimulai dari 1
        $nextRevisi = is_null($lastRevisi) ? 1 : ((int)$lastRevisi + 1);

        if (!$currentRecord) {
            $currentRecord = MonitoringStorageKimia::where('production_batch_id', $request->production_batch_id)
                ->where('batch_range', $request->batch_range)
                ->where('revisi', $lastRevisi)
                ->first();
        }

        return response()->json([
            'revisi' => $nextRevisi,
            'nomor_blending' => $currentRecord?->nomor_blending,
            'volume' => $currentRecord?->volume,
            'storage' => $currentRecord?->storage,
        ]);
    }

    public function getAvailableAdditionalBatch(Request $request)
    {
        $request->validate([
            'production_batch_id' => 'required|integer|exists:production_batches,id',
            'exclude_batch' => 'required|string'
        ]);

        $exclude = array_map('intval', explode('-', $request->exclude_batch));

        $currentPo = ProductionBatch::findOrFail($request->production_batch_id);
        $poNumber = $currentPo->po_number;

        // helper: proses kandidat untuk daftar production_batch_id tertentu
        $processCandidates = function (array $productionBatchIds) use ($exclude) {
            $all = $this->getPasteurisasiBatchesForProductionBatches($productionBatchIds);

            // group by composite key production_batch_id|batch_range to avoid mixing across PO
            $grouped = $all->groupBy(function ($item) {
                return $item->production_batch_id . '|' . $item->batch_range;
            });

            $allCandidates = [];

            foreach ($grouped as $key => $items) {
                $chosen = $items->sortByDesc(function ($item) {
                    return is_numeric($item->revisi) ? (int) $item->revisi : 0;
                })->first();

                if (! $chosen) continue;

                $numbers = [];

                // expand main batch_range (contoh "1-3" => [1,2,3])
                if (preg_match('/^\s*(\d+)\s*-\s*(\d+)\s*$/', $chosen->batch_range, $m)) {
                    $numbers = range((int)$m[1], (int)$m[2]);
                } else {
                    $numbers = [(int) filter_var($chosen->batch_range, FILTER_SANITIZE_NUMBER_INT)];
                }

                // ambil relasi tambahan dan expand tiap entry (bisa "5" atau "7-8")
                $related = is_array($chosen->additional_batches ?? null)
                    ? $chosen->additional_batches
                    : DB::table('monitoring_pasteurisasi_relations')
                        ->where('monitoring_pasteurisasi_id', $chosen->id)
                        ->pluck('batch')
                        ->toArray();

                foreach ($related as $rel) {
                    $rel = trim($rel);
                    if (preg_match('/^\s*(\d+)\s*-\s*(\d+)\s*$/', $rel, $rm)) {
                        $numbers = array_merge($numbers, range((int)$rm[1], (int)$rm[2]));
                    } elseif ($rel !== '') {
                        $numbers[] = (int) filter_var($rel, FILTER_SANITIZE_NUMBER_INT);
                    }
                }

                // unique dan sort ascending
                $numbers = array_values(array_unique($numbers));
                sort($numbers, SORT_NUMERIC);

                // jika ada irisan dengan exclude, skip
                if (!empty(array_intersect($numbers, $exclude))) {
                    continue;
                }

                // jika batch sudah ada di monitoring_storage_kimia untuk PO yang sama, skip
                $monitoringEntries = MonitoringStorageKimia::where('production_batch_id', $chosen->production_batch_id)->get();

                $usedMonitoringNumbers = [];
                foreach ($monitoringEntries as $mEntry) {
                    // expand monitoring main batch_range
                    if (preg_match('/^\s*(\d+)\s*-\s*(\d+)\s*$/', $mEntry->batch_range, $mm)) {
                        $usedMonitoringNumbers = array_merge($usedMonitoringNumbers, range((int)$mm[1], (int)$mm[2]));
                    } else {
                        $usedMonitoringNumbers[] = (int) filter_var($mEntry->batch_range, FILTER_SANITIZE_NUMBER_INT);
                    }

                    // expand related monitoring batches
                    $mRelated = DB::table('monitoring_storage_kimia_relations')
                        ->where('monitoring_storage_kimia_id', $mEntry->id)
                        ->pluck('batch')
                        ->toArray();

                    foreach ($mRelated as $mr) {
                        $mr = trim($mr);
                        if (preg_match('/^\s*(\d+)\s*-\s*(\d+)\s*$/', $mr, $rmr)) {
                            $usedMonitoringNumbers = array_merge($usedMonitoringNumbers, range((int)$rmr[1], (int)$rmr[2]));
                        } elseif ($mr !== '') {
                            $usedMonitoringNumbers[] = (int) filter_var($mr, FILTER_SANITIZE_NUMBER_INT);
                        }
                    }
                }

                $usedMonitoringNumbers = array_values(array_unique($usedMonitoringNumbers));

                // jika ada overlap dengan monitoring yang sudah ada, skip
                if (!empty(array_intersect($numbers, $usedMonitoringNumbers))) {
                    continue;
                }

                $allCandidates[] = [
                    'batch_range' => implode('-', $numbers),
                    'numbers' => $numbers,
                    'source_blending_id' => $chosen->id,
                    'production_batch_id' => $chosen->production_batch_id,
                ];
            }

            // ✅ FILTER: Hapus kandidat yang merupakan subset dari kandidat lain
            $result = [];

            foreach ($allCandidates as $candidate) {
                $isSubset = false;

                // Cek apakah kandidat ini adalah subset dari kandidat lain
                foreach ($allCandidates as $other) {
                    // Skip jika membandingkan dengan diri sendiri
                    if ($candidate['source_blending_id'] === $other['source_blending_id']) {
                        continue;
                    }

                    // Cek apakah semua numbers dari candidate ada di other
                    $diff = array_diff($candidate['numbers'], $other['numbers']);

                    // Jika diff kosong, berarti candidate adalah subset dari other
                    if (empty($diff) && count($candidate['numbers']) < count($other['numbers'])) {
                        $isSubset = true;
                        break;
                    }
                }

                // Hanya tambahkan jika bukan subset
                if (!$isSubset) {
                    $result[] = [
                        'batch_range' => $candidate['batch_range'],
                        'source_blending_id' => $candidate['source_blending_id'],
                        'production_batch_id' => $candidate['production_batch_id'],
                    ];
                }
            }

            return $result;
        };

        // Prioritas: semua production_batch dengan po_number yang sama
        $poGroupIds = ProductionBatch::where('po_number', $poNumber)->pluck('id')->toArray();
        $available = $processCandidates($poGroupIds);

        // Jika tidak ada di PO yang sama, cari dari PO lain (semua production_batch yang po_number berbeda)
        if (empty($available)) {
            $otherPoIds = ProductionBatch::where('po_number', '!=', $poNumber)->pluck('id')->toArray();
            $available = $processCandidates($otherPoIds);
        }

        // lampirkan po_number ke setiap hasil
        if (!empty($available)) {
            $poIds = array_unique(array_column($available, 'production_batch_id'));
            $poMap = ProductionBatch::whereIn('id', $poIds)->pluck('po_number', 'id')->toArray();

            foreach ($available as &$row) {
                $row['po_number'] = $poMap[$row['production_batch_id']] ?? null;
            }
            unset($row);
        }

        return response()->json(['data' => $available]);
    }

    public function getJalanBareng(Request $request)
    {
        $request->validate([
            'production_batch_id' => 'required|exists:production_batches,id'
        ]);

        $productionBatchId = $request->production_batch_id;
        $excludedDispositions = ['Resampling', 'Reject', 'Repro', 'Adjustment', 'Jalan Bareng', 'Leveling'];

        $usedBatchIds = MonitoringStorageKimiaRelation::pluck('monitoring_storage_kimia_id')->toArray();

        // Ambil dari PO yang sama dulu
        $mainSame = MonitoringStorageKimia::where('production_batch_id', $productionBatchId)
            ->whereNotIn('disposition', $excludedDispositions)
            ->whereNotIn('id', $usedBatchIds)
            ->with('productionBatch')
            ->orderByDesc('id')
            ->get();

        if ($mainSame->isNotEmpty()) {
            $mainBlending = $mainSame;
        } else {
            // Jika tidak ada di PO yang sama, ambil dari PO lain
            $mainBlending = MonitoringStorageKimia::where('production_batch_id', '!=', $productionBatchId)
                ->whereNotIn('disposition', $excludedDispositions)
                ->whereNotIn('id', $usedBatchIds)
                ->with('productionBatch')
                ->orderByDesc('id')
                ->get();
        }

        $result = $mainBlending->map(function ($item) {
            return [
                'id' => $item->id,
                'batch_range' => $item->batch_range,
                'po_id' => $item->production_batch_id,
                'po_number' => $item->productionBatch?->po_number ?? null,
                'nomor_blending' => $item->nomor_blending,
            ];
        })->values();

        return response()->json(['data' => $result]);
    }

    public function storeRevisi(MonitoringStorageKimiaUpdateRequest $request)
    {
        DB::beginTransaction();
        try {
            $oldSample = MonitoringStorageSample::with(['master', 'kimiaAnalysis'])->findOrFail($request->id_revisi_blending);
            $master = $oldSample->master;
            $disposition_revisi = $oldSample->kimiaAnalysis?->disposition;

            // ✅ Konversi ke array terlebih dahulu jika berupa string
            $additionalBatchesRaw = $request->additional_batch;
            if (is_string($additionalBatchesRaw)) {
                $additionalBatchesRaw = !empty($additionalBatchesRaw) ? [$additionalBatchesRaw] : [];
            } elseif (!is_array($additionalBatchesRaw)) {
                $additionalBatchesRaw = [];
            }

            $additionalBatches = array_filter($additionalBatchesRaw);

            // Validasi batch tambahan
            if ($disposition_revisi === 'Leveling') {
                if (count($additionalBatches) < 1) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Minimal 1 batch tambahan wajib diisi untuk disposisi "Leveling".'
                    ], 409);
                }
            } elseif ($disposition_revisi === 'Jalan Bareng') {
                if (count($additionalBatches) < 1) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Batch tambahan wajib diisi untuk disposisi "Jalan Bareng".'
                    ], 409);
                }
            }

            // Cek duplikasi revisi pada Master ini
            $exists = MonitoringStorageSample::where('monitoring_storage_master_id', $master->id)
                ->where('revisi', $request->revisi_blending)
                ->exists();

            if ($exists) {
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data revisi sudah ada, coba generate ulang.'
                ], 409);
            }

            // ✅ Pastikan production_batch_id_leveling juga di-handle dengan benar
            $poLevelingsRaw = $request->production_batch_id_leveling;
            if (is_string($poLevelingsRaw)) {
                $poLevelingsRaw = !empty($poLevelingsRaw) ? [$poLevelingsRaw] : [];
            } elseif (!is_array($poLevelingsRaw)) {
                $poLevelingsRaw = [];
            }

            $poLevelings = array_filter($poLevelingsRaw);

            if ($disposition_revisi === 'Drain') {
                $rawVolumeDrain = $request->volume_revisi;
                if ($rawVolumeDrain === null || $rawVolumeDrain === '' || (float) str_replace(',', '.', $rawVolumeDrain) <= 0) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'errors' => [
                            'volume_revisi' => ['Volume drain wajib diisi dan harus lebih besar dari 0.']
                        ],
                        'message' => 'Volume drain wajib diisi dan harus lebih besar dari 0.'
                    ], 422);
                }

                $prevVolume = (float) ($master->volume ?? 0);
                $drainAmount = (float) str_replace(',', '.', $rawVolumeDrain);

                if ($drainAmount > $prevVolume) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'errors' => [
                            'volume_revisi' => ["Volume drain (" . number_format($drainAmount, 0, ',', '.') . ") tidak boleh melebihi volume sebelumnya (" . number_format($prevVolume, 0, ',', '.') . ")."]
                        ],
                        'message' => "Volume drain (" . number_format($drainAmount, 0, ',', '.') . ") tidak boleh melebihi volume sebelumnya (" . number_format($prevVolume, 0, ',', '.') . ")."
                    ], 422);
                }

                $volume = max(0, $prevVolume - $drainAmount);
            } else {
                $volume = !empty($request->volume_revisi) ? $request->volume_revisi : $master->volume;
            }

            $targetStorage = !empty($request->storage_revisi) ? $request->storage_revisi : ($master->storage ?? null);
            $targetMaster = $master;

            if (in_array($disposition_revisi, ['Leveling', 'Jalan Bareng'], true)) {
                $allBatches = $this->mergeBatchRanges($request->batch_number_blending, $additionalBatches);
                $targetMaster = MonitoringStorageMaster::create([
                    'production_batch_id' => $request->id_productbatch_revisi_blending,
                    'monitoring_pasteurisasi_id' => $master->monitoring_pasteurisasi_id,
                    'batch_range' => $allBatches,
                    'split_ke' => $master->split_ke ?? 1,
                    'nomor_blending' => $request->no_blending_revisi,
                    'storage' => $disposition_revisi === 'Leveling' ? ($request->storage_revisi ?? $targetStorage) : $targetStorage,
                    'volume' => $volume,
                ]);
            } else {
                $targetMaster->update([
                    'nomor_blending' => $request->no_blending_revisi ?: $targetMaster->nomor_blending,
                    'storage' => $targetStorage,
                    'volume' => $volume,
                ]);
            }

            $newSample = MonitoringStorageSample::create([
                'monitoring_storage_master_id' => $targetMaster->id,
                'jenis_sampel' => ($disposition_revisi === 'Drain') ? 'After Drain' : $oldSample->jenis_sampel,
                'revisi' => $request->revisi_blending,
                'is_adjustment' => ($disposition_revisi === 'Leveling'),
                'not_standard' => false,
            ]);

            MonitoringStorageKimiaAnalysis::create([
                'monitoring_storage_sample_id' => $newSample->id,
            ]);

            MonitoringStorageMikroAnalysis::create([
                'monitoring_storage_sample_id' => $newSample->id,
            ]);

            if (in_array($disposition_revisi, ['Leveling', 'Jalan Bareng'], true)) {
                foreach ($additionalBatches as $i => $batch) {
                    DB::table('monitoring_storage_kimia_relations')->insert([
                        'monitoring_storage_kimia_id' => $newSample->id,
                        'batch' => $batch,
                        'production_batch_id' => $poLevelings[$i] ?? $request->id_productbatch_revisi_blending,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            $oldSample->update(['not_standard' => false]);

            DB::commit();

            if ($disposition_revisi === 'Drain') {
                $prodUrl = rtrim(env('PRODUCTION_URL', 'http://127.0.0.1:8001/'), '/');
                try {
                    $response = Http::timeout(5)->post("{$prodUrl}/api/monitoring-storage-kimia/drain", [
                        'production_batch_id' => $request->id_productbatch_revisi_blending,
                        'batch_range' => $request->batch_number_blending,
                        'storage' => $targetStorage,
                        'volume_drain' => $drainAmount,
                        'volume_after' => $volume,
                        'revisi' => $request->revisi_blending,
                    ]);

                    if (!$response->successful()) {
                        Log::warning("Gagal sync drain ke production ({$prodUrl}): " . $response->body());
                    }
                } catch (\Exception $apiEx) {
                    Log::warning("Gagal menghubungi production URL ({$prodUrl}) untuk drain: " . $apiEx->getMessage());
                }
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Data berhasil disimpan.',
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Error occurred, please try again.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    private function mergeBatchRanges($mainBatch, $additionalBatches)
    {
        // Parse batch utama
        $allNumbers = [];

        // Ambil angka dari batch utama (misal: "5-6" atau "5")
        if (strpos($mainBatch, '-') !== false) {
            $parts = explode('-', $mainBatch);
            foreach ($parts as $part) {
                $allNumbers[] = trim($part);
            }
        } else {
            $allNumbers[] = trim($mainBatch);
        }

        // ✅ Pastikan $additionalBatches adalah array
        if (!is_array($additionalBatches)) {
            $additionalBatches = [];
        }

        // Tambahkan batch tambahan
        foreach ($additionalBatches as $batch) {
            // Handle batch range (misal: "7-8") atau single batch (misal: "7")
            if (strpos($batch, '-') !== false) {
                $parts = explode('-', $batch);
                foreach ($parts as $part) {
                    $num = trim($part);
                    if (!in_array($num, $allNumbers)) {
                        $allNumbers[] = $num;
                    }
                }
            } else {
                $num = trim($batch);
                if (!in_array($num, $allNumbers)) {
                    $allNumbers[] = $num;
                }
            }
        }

        // Urutkan angka
        sort($allNumbers, SORT_NUMERIC);

        // Gabungkan dengan strip
        return implode('-', $allNumbers);
    }

    /**
     * Ambil daftar data Monitoring Pasteurisasi yang sudah dibuat di PRD (tanpa syarat Release/Selesai).
     * Urutan sumber:
     * 1. API Portal Produksi (/api/monitoring-pasteurisasi/batches)
     * 2. Fallback DB lokal `production.monitoring_pasteurisasi` (jika server PRD tidak aktif saat dev lokal)
     * 3. Fallback tabel lokal `monitoring_pasteurisasi` di QC (tanpa filter disposisi)
     */
    private function getPasteurisasiBatchesForProductionBatches(array $productionBatchIds, ?string $poNumber = null)
    {
        $productionBatchIds = array_values(array_unique(array_filter(array_map('intval', $productionBatchIds))));
        if (empty($productionBatchIds) && empty($poNumber)) {
            return collect();
        }

        // 1. Prioritas utama: API Portal Produksi
        try {
            $prodUrl = rtrim(env('PRODUCTION_URL', 'http://127.0.0.1:8001/'), '/');
            $queryParams = [];
            if (count($productionBatchIds) === 1) {
                $queryParams['production_batch_id'] = $productionBatchIds[0];
                if (!empty($poNumber)) {
                    $queryParams['po_number'] = $poNumber;
                }
            } else {
                $queryParams['production_batch_ids'] = implode(',', $productionBatchIds);
            }

            $response = Http::timeout(3)->get("{$prodUrl}/api/monitoring-pasteurisasi/batches", $queryParams);
            if ($response->successful()) {
                $payload = $response->json();
                if (($payload['status'] ?? null) === 'success' && is_array($payload['data'] ?? null)) {
                    return collect($payload['data'])->map(function ($row) use ($productionBatchIds) {
                        return (object) [
                            'id' => $row['id'] ?? null,
                            'production_batch_id' => count($productionBatchIds) === 1
                                ? $productionBatchIds[0]
                                : ($row['production_batch_id'] ?? null),
                            'batch_range' => $row['batch_range'] ?? null,
                            'nomor_blending' => $row['nomor_blending'] ?? null,
                            'volume' => $row['volume'] ?? null,
                            'volume_after_cooling' => $row['volume_after_cooling'] ?? null,
                            'storage' => $row['storage'] ?? null,
                            'split_ke' => (int) ($row['split_ke'] ?? 1),
                            'parent_id' => $row['parent_id'] ?? null,
                            'revisi' => $row['revisi'] ?? null,
                            'status_pasteurisasi' => $row['status_pasteurisasi'] ?? null,
                            'status' => $row['status'] ?? null,
                            'disposition' => $row['disposition'] ?? null,
                            'additional_batches' => is_array($row['additional_batches'] ?? null)
                                ? $row['additional_batches']
                                : [],
                        ];
                    });
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal mengambil data pasteurisasi dari API Production: ' . $e->getMessage());
        }

        // 2. Fallback DB lokal `production.monitoring_pasteurisasi` (untuk local dev jika server PRD tidak aktif)
        try {
            $prdBatchIds = $productionBatchIds;
            if (count($productionBatchIds) === 1 && !empty($poNumber)) {
                $matchedIds = DB::table('production.production_batches')
                    ->where('po_number', $poNumber)
                    ->pluck('id')
                    ->toArray();
                if (!empty($matchedIds)) {
                    $prdBatchIds = $matchedIds;
                }
            }

            $prdRows = DB::table('production.monitoring_pasteurisasi')
                ->whereIn('production_batch_id', $prdBatchIds)
                ->orderBy('id', 'asc')
                ->get();

            $prdIds = $prdRows->pluck('id')->all();
            $relationsMap = !empty($prdIds)
                ? DB::table('production.monitoring_pasteurisasi_relations')
                    ->whereIn('monitoring_pasteurisasi_id', $prdIds)
                    ->get()
                    ->groupBy('monitoring_pasteurisasi_id')
                : collect();

            return $prdRows->map(function ($row) use ($relationsMap, $productionBatchIds) {
                $relBatches = $relationsMap->get($row->id, collect())
                    ->pluck('batch')
                    ->filter()
                    ->values()
                    ->toArray();

                return (object) [
                    'id' => $row->id,
                    'production_batch_id' => count($productionBatchIds) === 1
                        ? $productionBatchIds[0]
                        : $row->production_batch_id,
                    'batch_range' => $row->batch_range,
                    'nomor_blending' => $row->nomor_blending,
                    'volume' => $row->volume,
                    'volume_after_cooling' => $row->volume_after_cooling ?? null,
                    'storage' => $row->storage,
                    'split_ke' => (int) ($row->split_ke ?? 1),
                    'parent_id' => $row->parent_id ?? null,
                    'revisi' => $row->revisi,
                    'status_pasteurisasi' => $row->status_pasteurisasi ?? null,
                    'status' => $row->status ?? null,
                    'disposition' => $row->disposition ?? null,
                    'additional_batches' => $relBatches,
                ];
            });
        } catch (\Throwable $e) {
            Log::warning('Fallback DB production.monitoring_pasteurisasi tidak tersedia: ' . $e->getMessage());
        }

        // 3. Fallback terakhir: tabel lokal QC `monitoring_pasteurisasi` (tanpa filter disposisi)
        return MonitoringPasteurisasi::with('additionalBatches')
            ->whereIn('production_batch_id', $productionBatchIds)
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($row) {
                return (object) [
                    'id' => $row->id,
                    'production_batch_id' => $row->production_batch_id,
                    'batch_range' => $row->batch_range,
                    'nomor_blending' => $row->nomor_blending,
                    'volume' => $row->volume,
                    'volume_after_cooling' => null,
                    'storage' => $row->storage,
                    'split_ke' => (int) ($row->split_ke ?? 1),
                    'parent_id' => null,
                    'revisi' => $row->revisi,
                    'status_pasteurisasi' => null,
                    'status' => $row->status,
                    'disposition' => $row->disposition,
                    'additional_batches' => $row->additionalBatches
                        ->pluck('batch')
                        ->filter()
                        ->values()
                        ->toArray(),
                ];
            });
    }

    private function findMatchingPasteurisasiItem($items, string $batchRangeRaw, string $batchRangeShort)
    {
        $sortLatest = function ($collection) {
            return $collection->sort(function ($a, $b) {
                $revA = is_numeric($a->revisi ?? null) ? (int) $a->revisi : 0;
                $revB = is_numeric($b->revisi ?? null) ? (int) $b->revisi : 0;
                if ($revA !== $revB) {
                    return $revB <=> $revA;
                }
                return ((int) ($b->id ?? 0)) <=> ((int) ($a->id ?? 0));
            })->first();
        };

        $exact = $items->filter(fn($item) => trim((string) ($item->batch_range ?? '')) === trim($batchRangeRaw));
        if ($exact->isNotEmpty()) {
            return $sortLatest($exact);
        }

        if ($batchRangeShort !== '' && $batchRangeShort !== $batchRangeRaw) {
            $short = $items->filter(fn($item) => trim((string) ($item->batch_range ?? '')) === trim($batchRangeShort));
            if ($short->isNotEmpty()) {
                return $sortLatest($short);
            }
        }

        return null;
    }

    /**
     * Cetak QR Code / 1D Barcode langsung ke Printer Thermal Server (TSPL / ESC-POS),
     * disamakan dengan mekanisme cetakCode pada Blending Awal di Portal Produksi.
     */
    public function cetakCode(Request $request, $id)
    {
        try {
            $sample = MonitoringStorageSample::with('master.productionBatch')->find($id);

            if (!$sample || !$sample->master) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Data Monitoring Storage tidak ditemukan.',
                ], 404);
            }

            if (!config('printer.enabled')) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Fitur printer thermal sedang dinonaktifkan di .env.',
                ], 400);
            }

            $master = $sample->master;
            $pb = $master->productionBatch;

            $type = strtolower((string) $request->input('type', 'kimia'));
            $isMikro = in_array($type, ['mikro', 'sm', 'monitoring_storage_mikro'], true);
            $is1DBarcode = ($type === 'barcode' || strtolower((string) $request->input('code_type', 'qr')) === 'barcode');

            $poNumber = $pb->po_number ?? '-';
            $date = $pb->date ?? now()->format('Y-m-d');
            $poCompact = strlen($poNumber) === 7
                ? substr($poNumber, 0, 4) . sprintf('%02d', (int) substr($poNumber, 4))
                : $poNumber;

            if ($isMikro) {
                $qrData = "MONITORING-STORAGE-MIKRO/{$poNumber}/{$date}/{$sample->id}";
                $barcodeData = "SM{$poCompact}{$sample->id}";
                $title = 'STORAGE MIKRO';
            } else {
                $qrData = "MONITORING-STORAGE-KIMIA/{$poNumber}/{$date}/{$sample->id}";
                $barcodeData = "SK{$poCompact}{$sample->id}";
                $title = 'STORAGE KIMIA';
            }

            $mode = config('printer.mode', 'windows');
            $protocol = config('printer.protocol', 'tspl');
            $printerName = config('printer.name', 'Thermal kassen');
            $printerIp = config('printer.ip', '127.0.0.1');
            $printerPort = (int) config('printer.port', 9100);

            if ($mode === 'windows') {
                $connector = new \Mike42\Escpos\PrintConnectors\WindowsPrintConnector($printerName);
            } else {
                $connector = new \Mike42\Escpos\PrintConnectors\NetworkPrintConnector($printerIp, $printerPort);
            }

            if ($protocol === 'tspl') {
                $tspl = "SIZE 58 mm, 30 mm\r\n";
                $tspl .= "GAP 3 mm, 0 mm\r\n";
                $tspl .= "DIRECTION 1\r\n";
                $tspl .= "CLS\r\n";

                if ($is1DBarcode) {
                    $tspl .= "BARCODE 40,20,\"128\",110,0,0,2,5,\"{$barcodeData}\"\r\n";
                    $tspl .= "TEXT 120,145,\"4\",0,1,1,\"{$barcodeData}\"\r\n";
                } else {
                    $tspl .= "QRCODE 15,15,L,7,A,0,\"{$qrData}\"\r\n";
                    $parts = explode('/', $qrData);
                    $lines = [];
                    if (count($parts) >= 4) {
                        $lines[] = $isMikro ? 'STORAGE-MIKRO/' : 'STORAGE-KIMIA/';
                        $lines[] = $parts[1] . '/';
                        $lines[] = $parts[2] . '/';
                        $lines[] = '#' . $parts[3] . ($sample->jenis_sampel ? ' ' . $sample->jenis_sampel : '');
                        $lines[] = 'B:' . ($master->batch_range ?? '-') . ' ' . ($master->storage ?? '');
                    } else {
                        $lines = $parts;
                    }
                    $y = 15;
                    foreach ($lines as $lineText) {
                        $safeLine = str_replace('"', "'", (string) $lineText);
                        $tspl .= "TEXT 210,{$y},\"3\",0,1,1,\"{$safeLine}\"\r\n";
                        $y += 30;
                    }
                }
                $tspl .= "PRINT 1,1\r\n";
                $connector->write($tspl);
                if (method_exists($connector, 'finalize')) {
                    $connector->finalize();
                } elseif (method_exists($connector, 'close')) {
                    $connector->close();
                }
            } else {
                $printer = new \Mike42\Escpos\Printer($connector);
                $printer->setJustification(\Mike42\Escpos\Printer::JUSTIFY_CENTER);
                $printer->text($title . "\n");

                if ($is1DBarcode) {
                    $printer->barcode($barcodeData, \Mike42\Escpos\Printer::BARCODE_CODE128);
                    $printer->text($barcodeData . "\n");
                } else {
                    $printer->qrCode($qrData, \Mike42\Escpos\Printer::QR_ECLEVEL_L, 6);
                    $printer->text($qrData . "\n");
                }

                $printer->feed(1);
                $printer->close();
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Kode ' . $title . ' berhasil dikirim ke printer ' . ($mode === 'windows' ? $printerName : "{$printerIp}:{$printerPort}") . '.',
            ]);
        } catch (\Throwable $e) {
            Log::error('Error printing thermal code monitoring storage: ' . $e->getMessage(), [
                'id' => $id,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal terhubung ke printer (' . $e->getMessage() . '). Pastikan printer terhubung dan nama/IP benar.',
            ], 500);
        }
    }
}
