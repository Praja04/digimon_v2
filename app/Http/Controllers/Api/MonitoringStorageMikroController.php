<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MonitoringStorageMaster;
use App\Models\MonitoringStorageMikroAnalysis;
use App\Models\MonitoringStorageSample;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class MonitoringStorageMikroController extends Controller
{
    public function store(Request $request): JsonResponse
    {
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

            $sample = MonitoringStorageSample::updateOrCreate(
                ['id' => $request->id],
                [
                    'monitoring_storage_master_id' => $master->id,
                    'jenis_sampel' => $request->jenis_sampel ?? null,
                ]
            );

            MonitoringStorageMikroAnalysis::firstOrCreate([
                'monitoring_storage_sample_id' => $sample->id,
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Data Monitoring Storage Mikro berhasil disimpan.',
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
}
