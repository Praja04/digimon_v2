<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MonitoringPasteurisasi;
use App\Models\MonitoringStorageMaster;
use App\Models\MonitoringTurunBlending;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class MonitoringPasteurisasiController extends Controller
{
    public static function getEnrichedItems($query = null): array
    {
        if (!$query) {
            $query = MonitoringPasteurisasi::with([
                'productionBatch:id,po_number,variant',
                'user:id,name,email',
            ]);
        }

        $items = $query->latest()->get();

        // Ambil data Monitoring Turun Blending terbaru per batch untuk info kelengkapan analisa
        $batchIds = $items->pluck('production_batch_id')->filter()->unique()->values();
        $tbByStorageKey = [];
        $tbByBatchKey = [];

        if ($batchIds->isNotEmpty()) {
            $turunRows = MonitoringTurunBlending::whereIn('production_batch_id', $batchIds)
                ->orderBy('id', 'asc')
                ->get(['id', 'production_batch_id', 'batch_range', 'storage', 'status', 'disposition', 'brix', 'visco', 'aw']);

            foreach ($turunRows as $tb) {
                $bKey = $tb->production_batch_id . '|' . $tb->batch_range;
                $sKey = $bKey . '|' . ($tb->storage ?? '');
                $tbByStorageKey[$sKey] = $tb;
                $tbByBatchKey[$bKey] = $tb;
            }
        }

        $isFilled = static fn($val): bool => $val !== null && $val !== '';

        return $items->map(function ($item) use ($tbByStorageKey, $tbByBatchKey, $isFilled) {
            $arr = $item->toArray();

            $bKey = $item->production_batch_id . '|' . $item->batch_range;
            $sKey = $bKey . '|' . ($item->storage ?? '');
            $tb = $tbByStorageKey[$sKey] ?? $tbByBatchKey[$bKey] ?? null;

            $hasAfcool = $isFilled($item->status)
                || $isFilled($item->disposition)
                || $isFilled($item->visco)
                || $isFilled($item->aw)
                || $isFilled($item->nacl)
                || $isFilled($item->bj)
                || $isFilled($item->brix)
                || $isFilled($item->organo)
                || $isFilled($item->endapan);

            $hasTurun = $tb && (
                $isFilled($tb->status)
                || $isFilled($tb->disposition)
                || $isFilled($tb->brix)
                || $isFilled($tb->visco)
                || $isFilled($tb->aw)
            );

            $arr['has_afcool_analisa'] = $hasAfcool;
            $arr['has_turun_blending_analisa'] = (bool) $hasTurun;
            $arr['turun_blending_status'] = $tb?->status;
            $arr['turun_blending_disposition'] = $tb?->disposition;

            return $arr;
        })->values()->all();
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $query = MonitoringPasteurisasi::with([
                'productionBatch:id,po_number,variant',
                'user:id,name,email'
            ]);

            if ($request->has('production_batch_id')) {
                $query->where('production_batch_id', $request->production_batch_id);
            }

            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            $data = self::getEnrichedItems($query);

            return response()->json([
                'success' => true,
                'message' => 'Data retrieved successfully',
                'data'    => $data,
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            Log::error('Error fetching monitoring pasteurisasi', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data.',
                'error'   => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show($id)
    {
        try {
            $monitoringPasteurisasi = MonitoringPasteurisasi::with([
                'productionBatch:id,po_number,variant',
                'user:id,name,email'
            ])->findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Data retrieved successfully',
                'data' => $monitoringPasteurisasi
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function store(Request $request): JsonResponse
    {
        MonitoringPasteurisasi::updateOrCreate(
            ['id' => $request->id],
            [
                'production_batch_id' => $request->production_batch_id,
                'batch_range' => $request->batch_range,
                'nomor_blending' => $request->nomor_blending,
                'volume' => $request->volume,
                'storage' => $request->storage,
                'split_ke' => (int) ($request->split_ke ?? 1),
                'split_reason' => $request->split_reason,
            ]
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Data Monitoring Pasteurisasi berhasil disimpan.',
        ], Response::HTTP_CREATED);
    }

    /**
     * Dipanggil oleh PRD setelah OP PRD mengeksekusi Pisah STK (STK 1 -> STK 2).
     * Menutup not_standard & mencatat split_reason di monitoring_pasteurisasi dan monitoring_turun_blending QC
     * (volume STK 1 tidak dikurangi; volume aktual masing-masing STK diinput mandiri lewat Input Volume Masuk STK).
     */
    public function syncSplitVolume(Request $request): JsonResponse
    {
        try {
            $reason = $request->split_reason;

            if ($request->filled('pasteurisasi_id')) {
                $mp = MonitoringPasteurisasi::find($request->pasteurisasi_id);
                if ($mp) {
                    $updateData = [
                        'not_standard' => 0,
                        'split_reason' => $reason ?? $mp->split_reason,
                    ];
                    if ($request->filled('volume_sisa_stk1')) {
                        $updateData['volume'] = $request->volume_sisa_stk1;
                    }
                    $mp->update($updateData);
                }

                if ($request->filled('volume_sisa_stk1')) {
                    MonitoringStorageMaster::where('monitoring_pasteurisasi_id', $request->pasteurisasi_id)
                        ->update(['volume' => $request->volume_sisa_stk1]);
                }
            }

            if ($request->filled('turun_blending_id')) {
                $tb = MonitoringTurunBlending::find($request->turun_blending_id);
                if ($tb) {
                    $tbUpdate = [
                        'not_standard' => 0,
                        'split_reason' => $reason ?? $tb->split_reason,
                    ];
                    if ($request->filled('volume_sisa_stk1')) {
                        $tbUpdate['volume'] = $request->volume_sisa_stk1;
                    }
                    $tb->update($tbUpdate);
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Status Pisah STK berhasil disinkronkan ke QC.',
            ], Response::HTTP_OK);
        } catch (\Throwable $e) {
            Log::error('Error syncSplitVolume QC: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyinkronkan Pisah STK di QC.',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update_revisi(Request $request): JsonResponse
    {
        Log::info('Menerima request revisi monitoring pasteurisasi dari Produksi', [
            'request_data' => $request->all(),
        ]);

        DB::beginTransaction();

        try {
            // Create atau update monitoring_pasteurisasi
            $monitoringPasteurisasi = MonitoringPasteurisasi::updateOrCreate(
                ['id' => $request->id],
                [
                    'production_batch_id' => $request->production_batch_id,
                    'batch_range' => $request->batch_range,
                    'nomor_blending' => $request->nomor_blending,
                    'volume' => $request->volume,
                    'storage' => $request->storage,
                    'revisi' => $request->revisi,
                    'disposition' => null,
                    'disposition_remark' => null,
                    'is_adjustment' => $request->is_adjustment ?? 0,
                    'not_standard' => $request->not_standard ?? 0,
                    'status' => null,
                ]
            );

            // Jika ada additional_batches, simpan ke monitoring_pasteurisasi_relations
            if (!empty($request->additional_batches) && is_array($request->additional_batches)) {
                // Hapus relasi lama jika ada
                DB::table('monitoring_pasteurisasi_relations')
                    ->where('monitoring_pasteurisasi_id', $monitoringPasteurisasi->id)
                    ->delete();

                // Insert relasi baru dengan ID yang sama dari Produksi
                foreach ($request->additional_batches as $additionalBatch) {
                    DB::table('monitoring_pasteurisasi_relations')->insert([
                        'id' => $additionalBatch['id'],
                        'monitoring_pasteurisasi_id' => $additionalBatch['monitoring_pasteurisasi_id'],
                        'batch' => $additionalBatch['batch'],
                        'production_batch_id' => $additionalBatch['production_batch_id'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::commit();

            Log::info('Berhasil menyimpan revisi monitoring pasteurisasi dari Produksi', [
                'id' => $monitoringPasteurisasi->id,
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Data Monitoring Pasteurisasi revisi berhasil disimpan.',
                'data' => $monitoringPasteurisasi,
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error menyimpan revisi monitoring pasteurisasi', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan data.',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
