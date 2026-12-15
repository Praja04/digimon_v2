<?php

namespace App\Http\Controllers\Api;

use App\Events\ForemanAutoReportNotification;
use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\ProductionBatch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class AutoReportNotificationController extends Controller
{
    /**
     * Menerima Auto Report Per Jam dari PRD dan menampilkan notifikasi info HANYA ke Foreman QC (role = 2).
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'production_batch_id' => 'nullable|integer',
            'reported_hour' => 'nullable|string|max:20',
        ]);

        try {
            // Hanya role Foreman (role = 2 di tabel users QC)
            $foremanUsers = User::where('role', 2)->pluck('id');

            if ($foremanUsers->isEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Tidak ada user Foreman ditemukan.',
                    'recipients' => 0,
                ], Response::HTTP_OK);
            }

            $pbId = null;
            if ($request->filled('production_batch_id') && ProductionBatch::where('id', $request->production_batch_id)->exists()) {
                $pbId = (int) $request->production_batch_id;
            }

            $redirectUrl = $pbId
                ? route('analisa.monitoring-storage-kimia.show', ['id' => $pbId])
                : route('analisa.monitoring-storage-kimia.index');

            $now = now();
            $rows = [];
            foreach ($foremanUsers as $userId) {
                $rows[] = [
                    'user_id' => $userId,
                    'production_batch_id' => $pbId,
                    'process' => 'Monitoring Storage Kimia',
                    'title' => $request->title,
                    'status_disposition' => 'Info Auto Report',
                    'message' => $request->message,
                    'status' => 'unread',
                    'redirect' => $redirectUrl,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            Notification::insert($rows);

            try {
                broadcast(new ForemanAutoReportNotification(
                    $request->title,
                    $request->message,
                    $pbId,
                    $request->reported_hour,
                    $redirectUrl
                ));
            } catch (\Throwable $e) {
                Log::warning('ForemanAutoReportNotification broadcast failed: ' . $e->getMessage());
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Auto Report Info berhasil dikirim ke Foreman QC.',
                'recipients' => count($rows),
            ], Response::HTTP_CREATED);
        } catch (\Throwable $e) {
            Log::error('Error AutoReportNotificationController::store: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan notifikasi Auto Report di QC.',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
