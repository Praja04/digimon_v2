<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MonitoringStorageKimia;
use App\Models\MonitoringStorageKimiaAnalysis;
use App\Models\MonitoringStorageMaster;
use App\Models\MonitoringStorageMikroAnalysis;
use App\Models\MonitoringStorageSample;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class MonitoringStorageKimiaController extends Controller
{
    public function show($id)
    {
        try {
            $monitoringStorageKimia = MonitoringStorageKimia::with([
                'productionBatch:id,po_number,variant',
                'color:id,name,code',
                'user:id,name,email'
            ])->findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Data retrieved successfully',
                'data' => $monitoringStorageKimia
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
        DB::beginTransaction();
        try {
            $master = MonitoringStorageMaster::firstOrCreate(
                [
                    'production_batch_id' => $request->production_batch_id,
                    'monitoring_pasteurisasi_id' => $request->monitoring_pasteurisasi_id,
                    'batch_range' => $request->batch_range,
                    'storage' => $request->storage,
                ],
                [
                    'nomor_blending' => $request->nomor_blending,
                    'volume' => $request->volume,
                ]
            );

            $sample = MonitoringStorageSample::updateOrCreate(
                ['id' => $request->id],
                [
                    'monitoring_storage_master_id' => $master->id,
                    'jenis_sampel' => $request->jenis_sampel ?? null,
                    'revisi' => $request->revisi ?? null,
                ]
            );

            MonitoringStorageKimiaAnalysis::firstOrCreate([
                'monitoring_storage_sample_id' => $sample->id,
            ]);

            MonitoringStorageMikroAnalysis::firstOrCreate([
                'monitoring_storage_sample_id' => $sample->id,
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Data Monitoring Storage Kimia berhasil disimpan.',
            ], Response::HTTP_CREATED);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan data.',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update_revisi(Request $request): JsonResponse
    {
        Log::info('Menerima request revisi monitoring storage kimia dari Produksi', [
            'request_data' => $request->all(),
        ]);

        DB::beginTransaction();

        try {
            $master = MonitoringStorageMaster::firstOrCreate(
                [
                    'production_batch_id' => $request->production_batch_id,
                    'batch_range' => $request->batch_range,
                    'storage' => $request->storage,
                ],
                [
                    'monitoring_pasteurisasi_id' => $request->monitoring_pasteurisasi_id,
                    'nomor_blending' => $request->nomor_blending,
                    'volume' => $request->volume,
                ]
            );

            if (!is_null($request->volume)) {
                $master->update(['volume' => $request->volume]);
            }

            $sample = MonitoringStorageSample::updateOrCreate(
                ['id' => $request->id],
                [
                    'monitoring_storage_master_id' => $master->id,
                    'jenis_sampel' => $request->jenis_sampel ?? null,
                    'revisi' => $request->revisi,
                    'is_adjustment' => (bool) ($request->is_adjustment ?? false),
                    'not_standard' => (bool) ($request->not_standard ?? false),
                ]
            );

            MonitoringStorageKimiaAnalysis::updateOrCreate(
                ['monitoring_storage_sample_id' => $sample->id],
                [
                    'disposition' => null,
                    'disposition_remark' => null,
                    'status' => null,
                ]
            );

            MonitoringStorageMikroAnalysis::firstOrCreate([
                'monitoring_storage_sample_id' => $sample->id,
            ]);

            // Jika ada additional_batches, simpan ke monitoring_storage_kimia_relations
            if (!empty($request->additional_batches) && is_array($request->additional_batches)) {
                DB::table('monitoring_storage_kimia_relations')
                    ->where('monitoring_storage_kimia_id', $sample->id)
                    ->delete();

                foreach ($request->additional_batches as $additionalBatch) {
                    DB::table('monitoring_storage_kimia_relations')->insert([
                        'id' => $additionalBatch['id'],
                        'monitoring_storage_kimia_id' => $additionalBatch['monitoring_storage_kimia_id'],
                        'batch' => $additionalBatch['batch'],
                        'production_batch_id' => $additionalBatch['production_batch_id'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::commit();

            Log::info('Berhasil menyimpan revisi monitoring storage kimia dari Produksi', [
                'id' => $sample->id,
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Data Monitoring Storage Kimia revisi berhasil disimpan.',
                'data' => MonitoringStorageKimia::find($sample->id),
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error menyimpan revisi monitoring storage kimia', [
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

    /**
     * Dipanggil oleh PRD setelah OP PRD menginput Volume Drain (Disposisi QC = Drain).
     * Menandai record Drain selesai diproses sehingga Field QC bisa langsung kirim sampel ulang (After Drain).
     */
    public function drainCompleted(Request $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $sample = null;
            if ($request->filled('id')) {
                $sample = MonitoringStorageSample::with(['master', 'kimiaAnalysis'])->find($request->id);
            }

            if (!$sample && $request->filled('production_batch_id') && $request->filled('batch_range')) {
                $sample = MonitoringStorageSample::with(['master', 'kimiaAnalysis'])
                    ->whereHas('master', function ($q) use ($request) {
                        $q->where('production_batch_id', $request->production_batch_id)
                            ->where('batch_range', $request->batch_range);
                    })
                    ->whereHas('kimiaAnalysis', fn($q) => $q->where('disposition', 'Drain'))
                    ->orderByDesc('id')
                    ->first();
            }

            if (!$sample) {
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data Monitoring Storage Kimia tidak ditemukan.',
                ], Response::HTTP_NOT_FOUND);
            }

            $sample->update([
                'not_standard' => false,
                'volume_drain' => $request->volume_drain ?? $sample->volume_drain,
                'drained_at' => now(),
            ]);

            if ($sample->master && $request->filled('volume_after')) {
                $sample->master->update([
                    'volume' => $request->volume_after,
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Status Drain berhasil disinkronkan ke QC. Field QC dapat mengirim sampel After Drain.',
                'data' => MonitoringStorageKimia::find($sample->id),
            ], Response::HTTP_OK);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error drainCompleted API QC: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memproses drain-completed di QC.',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
