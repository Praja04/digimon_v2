<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\BlendingAfterAdjustMikro;
use App\Support\DashboardDateFilter;
use Illuminate\Http\Request;

class BlendingAfterAdjustController extends Controller
{
    private function baseQuery(Request $request, array &$filterMeta)
    {
        $variant = $request->input('variant');

        $query = BlendingAfterAdjustMikro::with(['productionBatch:id,po_number,variant'])
            ->select(
                'id',
                'batch_range',
                'nomor_blending',
                'volume',
                'nama_analis',
                'shift',
                'eb',
                'tpc',
                'ym',
                'hasil',
                'production_batch_id',
                'created_at'
            );

        $filterMeta = DashboardDateFilter::apply($query, $request, 'created_at', 'today');

        if ($variant) {
            $query->whereHas('productionBatch', function ($q) use ($variant) {
                $q->where('variant', $variant);
            });
        }

        return $query->orderBy('created_at');
    }

    public function analisaBlendingAfterAdjust(Request $request)
    {
        $filterMeta = [];
        $rows = $this->baseQuery($request, $filterMeta)->get();

        $data = $rows->map(function ($item) {
            return [
                'id'             => $item->id,
                'batch_range'    => $item->batch_range,
                'nomor_blending' => $item->nomor_blending,
                'volume'         => $item->volume,
                'nama_analis'    => $item->nama_analis,
                'shift'          => DashboardDateFilter::detectShift($item->created_at),
                'eb'             => $item->eb,
                'tpc'            => $item->tpc,
                'ym'             => $item->ym,
                'hasil'          => $item->hasil,
                'created_at'     => optional($item->created_at)->toDateTimeString(),
                'po_number'      => optional($item->productionBatch)->po_number,
                'variant'        => optional($item->productionBatch)->variant,
            ];
        })->values();

        return response()->json([
            'blending_after_adjust' => $data,
            'meta'                  => [
                'range'         => $filterMeta['range'] ?? 'today',
                'start_date'    => $filterMeta['start_date'] ?? null,
                'end_date'      => $filterMeta['end_date'] ?? null,
                'shift'         => $filterMeta['shift'] ?? null,
                'total_records' => $data->count(),
            ],
        ]);
    }

    public function analisaDisposisi(Request $request)
    {
        $filterMeta = [];
        $rows = $this->baseQuery($request, $filterMeta)->get();

        $withHasil = $rows->filter(fn($item) => !empty($item->hasil));
        $dispositions = $withHasil
            ->groupBy('hasil')
            ->map(fn($group) => $group->count());

        return response()->json([
            'disposition_summary' => $dispositions,
            'total_batches'       => $dispositions->sum(),
            'total_records'       => $rows->count(),
            'without_hasil'       => $rows->count() - $withHasil->count(),
            'meta'                => [
                'range'      => $filterMeta['range'] ?? 'today',
                'start_date' => $filterMeta['start_date'] ?? null,
                'end_date'   => $filterMeta['end_date'] ?? null,
                'shift'      => $filterMeta['shift'] ?? null,
            ],
        ]);
    }
}
