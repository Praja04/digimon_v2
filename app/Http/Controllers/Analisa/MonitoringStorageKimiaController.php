<?php

namespace App\Http\Controllers\Analisa;

use App\Events\ProcessOutsideDisposition;
use App\Http\Controllers\Controller;
use App\Http\Requests\Analisa\MonitoringPasteurisasiUpdateRequest;
use App\Http\Requests\Analisa\MonitoringStorageKimiaUpdateRequest;
use App\Models\Color;
use App\Models\MonitoringStorageKimia;
use App\Models\MonitoringStorageKimiaAnalysis;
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
                ->has('monitoringStorageKimia')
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

            return DataTables::of($monitoringStorageKimia)
                ->addIndexColumn()
                ->addColumn('description', function ($data) {
                    return  $data->description ?? '-';
                })
                ->addColumn('blending_count', function ($data) {
                    return  $data->monitoringStorageKimia->count() ?? '-';
                })
                ->addColumn('status', function ($data) {
                    $isComplete = $data->isMonitoringStorageKimiaComplete();
                    $icon = $isComplete ? '✅' : '⌛';
                    $text = $isComplete ? 'Complete' : 'Progress';

                    return '<span>' . $icon . ' ' . $text . '</span>';
                })
                ->addColumn('action', function ($data) {
                    $showUrl = route('analisa.monitoring-storage-kimia.show', ['id' => $data->id]);

                    return '
                    <a href="' . $showUrl . '" class="btn btn-sm btn-primary" title="Lihat Detail">
                        <i class="mdi mdi-eye"></i> Lihat
                    </a>
                ';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('app.analisa.monitoring_storage_kimia.index');
    }

    public function summary(Request $request, $id)
    {
        $productionBatch = ProductionBatch::with([
            'monitoringStorageKimia.additionalBatches',
            'monitoringStorageKimia.user'
        ])->findOrFail($id);

        $allSamples = $productionBatch->monitoringStorageKimia;

        // Group samples by blending / batch
        $groupedBlendings = $allSamples->groupBy(function ($item) {
            return $item->nomor_blending ?: ($item->batch_range ?: '1');
        })->sortKeys();

        $blendings = [];
        foreach ($groupedBlendings as $blendingKey => $items) {
            $awal = $items->firstWhere('jenis_sampel', 'Awal');
            $tengah = $items->firstWhere('jenis_sampel', 'Tengah');
            $akhir = $items->firstWhere('jenis_sampel', 'Akhir');
            $otherSamples = $items->reject(function ($i) {
                return in_array($i->jenis_sampel, ['Awal', 'Tengah', 'Akhir']);
            });

            $first = $items->first();
            $blendings[] = [
                'blending_key' => $blendingKey,
                'nomor_blending' => $first->nomor_blending ?? $blendingKey,
                'batch_range' => $first->batch_range ?? '-',
                'storage' => $first->storage ?? '-',
                'volume' => $first->volume ?? '-',
                'awal' => $awal,
                'tengah' => $tengah,
                'akhir' => $akhir,
                'other_samples' => $otherSamples->values(),
                'total_samples' => $items->count(),
            ];
        }

        $summaryData = [
            'total_samples' => $allSamples->count(),
            'count_awal' => $allSamples->where('jenis_sampel', 'Awal')->count(),
            'count_tengah' => $allSamples->where('jenis_sampel', 'Tengah')->count(),
            'count_akhir' => $allSamples->where('jenis_sampel', 'Akhir')->count(),
            'count_ok' => $allSamples->where('status', 'OK')->count(),
            'count_not_ok' => $allSamples->where('status', 'NOT OK')->count(),
            'count_pending' => $allSamples->whereNull('status')->count(),
            'is_complete' => $productionBatch->isMonitoringStorageKimiaComplete(),
        ];

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'production_batch' => $productionBatch,
                'summary' => $summaryData,
                'blendings' => $blendings,
                'all_samples' => $allSamples,
            ]);
        }

        return view('app.analisa.monitoring_storage_kimia.summary', compact('productionBatch', 'blendings', 'summaryData', 'allSamples'));
    }

    public function show($id)
    {
        $productionBatch = ProductionBatch::with([
            'monitoringStorageKimia.additionalBatches'
        ])->findOrFail($id);

        foreach ($productionBatch->monitoringStorageKimia as $blending) {
            // Tambahkan properti custom 'additional_batch_info' ke setiap data
            $blending->additional_batch_info = $blending->additionalBatches->isNotEmpty()
                ? $blending->additionalBatches
                : null;

            $blending->po_number = $productionBatch->po_number;
        }

        return view('app.analisa.monitoring_storage_kimia.show', compact('productionBatch'));
    }

    public function show_batch($id)
    {
        $blending = MonitoringStorageKimia::with([
            'additionalBatches',
            'productionBatch',
        ])->findOrFail($id);


        return view('app.analisa.monitoring_storage_kimia.show_batch', compact('blending'));
    }

    public function edit($id)
    {
        try {
            $data = MonitoringStorageKimia::with(['user', 'productionBatch'])->find($id);

            if (!$data) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data tidak ditemukan.',
                ], 404);
            }

            // Ambil semua sampel pada production batch (PO) ini untuk perbandingan parameter Awal, Tengah, Akhir
            $poSamples = MonitoringStorageKimia::with('user')
                ->where('production_batch_id', $data->production_batch_id)
                ->get();

            $groupedBlendings = $poSamples->groupBy(function ($item) {
                return $item->nomor_blending ?: ($item->batch_range ?: '1');
            })->sortKeys();

            $blendings = [];
            foreach ($groupedBlendings as $blendingKey => $items) {
                $first = $items->first();
                $blendings[] = [
                    'blending_key' => (string) $blendingKey,
                    'nomor_blending' => $first->nomor_blending ?? $blendingKey,
                    'batch_range' => $first->batch_range ?? '-',
                    'storage' => $first->storage ?? '-',
                    'volume' => $first->volume ?? '-',
                    'awal' => $items->firstWhere('jenis_sampel', 'Awal'),
                    'tengah' => $items->firstWhere('jenis_sampel', 'Tengah'),
                    'akhir' => $items->firstWhere('jenis_sampel', 'Akhir'),
                ];
            }

            $currentBlendingKey = (string) ($data->nomor_blending ?: ($data->batch_range ?: '1'));

            $responseData = $data->toArray();
            $responseData['po_number'] = $data->productionBatch->po_number ?? '-';
            $responseData['blendings'] = $blendings;
            $responseData['current_blending_key'] = $currentBlendingKey;

            return response()->json($responseData);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan, silakan coba lagi.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(MonitoringStorageKimiaUpdateRequest $request)
    {
        DB::beginTransaction();
        try {
            $id = $request->id;

            $sample = MonitoringStorageSample::with(['master', 'kimiaAnalysis'])->findOrFail($id);
            $master = $sample->master;
            $analysis = $sample->kimiaAnalysis ?: MonitoringStorageKimiaAnalysis::firstOrCreate([
                'monitoring_storage_sample_id' => $sample->id,
            ]);

            $isUpdate = !is_null($analysis->status);
            $userRole = auth()->user()->role;

            if ($userRole === 'Analis Kimia') {
                if (!is_null($analysis->disposition)) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data sudah di-dispose oleh Foreman. Tidak dapat diubah.'
                    ], 403);
                }
            } elseif ($userRole === 'Foreman') {
                if (is_null($analysis->status)) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Belum ada status dari Analis. Tidak dapat memberi disposisi.'
                    ], 403);
                }
            }

            $status_disposition = $request->status_disposition;
            $remark = $request->disposition_remark ?? null;

            if (in_array($status_disposition, ['NOT OK', 'Adjustment']) && empty($remark)) {
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kolom keterangan (remarks) wajib diisi untuk status ini.'
                ], 409);
            }

            // Cek apakah status berubah
            $statusChanged = ($analysis->status !== $status_disposition);
            $dispositionChanged = false;

            $analysisUpdate = [
                'brix' => $request->brix,
                'visco' => $request->visco,
                'nacl' => $request->nacl,
                'bj' => $request->bj,
                'ph' => $request->ph,
                'aw' => $request->aw,
                'tn' => $request->tn,
                'organo' => $request->organo,
                'buih' => $request->buih,
                'aroma' => $request->aroma,
                'kristal' => $request->kristal,
                'endapan' => $request->endapan,
                'status' => $status_disposition,
                'disposition_remark' => $remark,
            ];

            $sampleUpdate = [];

            if ($userRole === 'Analis Kimia') {
                $analysisUpdate['disposition'] = null;

                if (!$isUpdate) {
                    $analysisUpdate['created_by'] = auth()->user()->id;
                }
            } elseif ($userRole === 'Foreman') {
                // Foreman wajib pilih disposition
                if (!$request->filled('disposition')) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Foreman wajib memilih disposisi.'
                    ], 409);
                }

                $disposition = $request->disposition;
                $dispositionChanged = ($analysis->disposition !== $disposition);
                $analysisUpdate['disposition'] = $disposition;
            }

            // Handle Adjustment
            $adjustmentAir = null;
            $adjustmentGaram = null;
            $adjustmentGula = null;

            if ($status_disposition === 'Adjustment') {
                if (!empty($request->adjustment_qty_air)) {
                    $adjustmentAir = str_replace(',', '.', $request->adjustment_qty_air);
                }
                if (!empty($request->adjustment_qty_garam)) {
                    $adjustmentGaram = str_replace(',', '.', $request->adjustment_qty_garam);
                }
                if (!empty($request->adjustment_qty_gula)) {
                    $adjustmentGula = str_replace(',', '.', $request->adjustment_qty_gula);
                }

                $analysisUpdate['adjustment_qty_air'] = $adjustmentAir;
                $analysisUpdate['adjustment_qty_garam'] = $adjustmentGaram;
                $analysisUpdate['adjustment_qty_gula'] = $adjustmentGula;
                $sampleUpdate['not_standard'] = true;
            } else {
                // Jika status bukan Adjustment lagi, clear adjustment data
                if ($statusChanged) {
                    $analysisUpdate['adjustment_qty_air'] = null;
                    $analysisUpdate['adjustment_qty_garam'] = null;
                    $analysisUpdate['adjustment_qty_gula'] = null;
                    $sampleUpdate['not_standard'] = false;
                }
            }

            // Handle Resampling / Drain / Leveling / Jalan Bareng (hanya untuk Foreman)
            if ($userRole === 'Foreman') {
                if ($analysisUpdate['disposition'] === 'Resampling') {
                    $analysisUpdate['disposition_remark'] = $remark ? $remark . ' (Resampling)' : 'Resampling';
                    $sampleUpdate['not_standard'] = true;
                }

                if ($analysisUpdate['disposition'] === 'Jalan Bareng') {
                    $sampleUpdate['not_standard'] = true;
                }

                if ($analysisUpdate['disposition'] === 'Leveling') {
                    $sampleUpdate['not_standard'] = true;
                }

                if ($analysisUpdate['disposition'] === 'Drain') {
                    $sampleUpdate['not_standard'] = true;
                }
            }

            if ($request->filled('revisi')) {
                $sampleUpdate['revisi'] = $request->revisi;
            }

            $analysis->update($analysisUpdate);
            if (!empty($sampleUpdate)) {
                $sample->update($sampleUpdate);
            }
            $sample->refresh();
            $analysis->refresh();

            // Build remark text for API payload
            if ($remark !== null && $remark !== '-' && $status_disposition !== 'Adjustment') {
                $remarkText = $remark;
            } elseif ($status_disposition === 'Adjustment') {
                $remarkText = sprintf(
                    'Adjustment Air: %s Liter, Garam: %s Kg, Gula: %s Kg',
                    $adjustmentAir ?? 0,
                    $adjustmentGaram ?? 0,
                    $adjustmentGula ?? 0
                );
            } elseif ((bool) $sample->not_standard) {
                $remarkText = 'Adjustment';
            } else {
                $remarkText = '-';
            }

            if ($statusChanged || ($userRole === 'Foreman' && $dispositionChanged)) {
                $syncPayload = [
                    'id' => $sample->id,
                    'production_batch_id' => $master->production_batch_id,
                    'monitoring_pasteurisasi_id' => $master->monitoring_pasteurisasi_id,
                    'batch_range' => $master->batch_range,
                    'nomor_blending' => $master->nomor_blending,
                    'volume' => $master->volume,
                    'disposition' => $analysis->disposition,
                    'disposition_remark' => $remarkText,
                    'revisi' => $sample->revisi,
                    'is_adjustment' => $status_disposition === 'Adjustment',
                    'not_standard' => (bool) $sample->not_standard,
                    'storage' => $master->storage,
                    'jenis_sampel' => $sample->jenis_sampel,
                    'status' => $status_disposition,
                ];

                $prdSynced = false;
                try {
                    $prodUrl = rtrim(env('PRODUCTION_URL', 'http://127.0.0.1:8001/'), '/');
                    $syncRes = Http::timeout(5)->post("{$prodUrl}/api/monitoring-storage-kimia", $syncPayload);
                    $prdSynced = $syncRes->successful();
                    if (!$prdSynced) {
                        Log::error('API Monitoring Storage Kimia Error: ' . $syncRes->body());
                    }
                } catch (\Exception $apiException) {
                    Log::error('API Monitoring Storage Kimia Error: ' . $apiException->getMessage());
                }

                if (!$prdSynced) {
                    try {
                        DB::table('production.monitoring_storage_kimia')->updateOrInsert(
                            ['id' => $sample->id],
                            $syncPayload + ['updated_at' => now()]
                        );
                    } catch (\Throwable $dbEx) {
                        // abaikan jika DB PRD terpisah server
                    }
                }
            }

            DB::commit();

            $shouldSendNotification = false;
            $notificationTitle = "Monitoring Storage Kimia - Batch " . $master->batch_range . ($sample->jenis_sampel ? " ({$sample->jenis_sampel})" : '');

            if ($userRole === 'Analis Kimia') {
                $shouldSendNotification = true;
                $notificationTitle .= " - Menunggu Review Foreman";
            }

            if ($shouldSendNotification) {
                event(new ProcessOutsideDisposition(
                    $notificationTitle,
                    $master->production_batch_id,
                    'Monitoring Storage Kimia',
                    $status_disposition,
                    $remarkText,
                    route('analisa.monitoring-storage-kimia.show', $master->production_batch_id)
                ));
            }

            // Pesan response berdasarkan role
            if ($userRole === 'Analis Kimia') {
                $message = $isUpdate
                    ? 'Data berhasil diperbarui.'
                    : 'Data berhasil disimpan.';
            } elseif ($userRole === 'Foreman') {
                $message = 'Disposisi berhasil diberikan.';
            } else {
                $message = 'Data berhasil disimpan.';
            }

            return response()->json([
                'status'  => 'success',
                'message' => $message,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan, silakan coba lagi.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
