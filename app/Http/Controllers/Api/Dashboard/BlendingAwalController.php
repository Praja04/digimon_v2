<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\BlendingAwal;
use App\Support\DashboardDateFilter;
use Illuminate\Http\Request;

class BlendingAwalController extends Controller
{
    /**
     * Query semua data Blending Awal (revisi NULL atau 0) sesuai filter range/shift/variant.
     * Tidak lagi memakai groupBy + firstWhere yang sebelumnya menghilangkan baris revisi=NULL
     * yang memiliki production_batch_id & batch_range sama.
     */
    private function baseQuery(Request $request, array &$filterMeta)
    {
        $variant = $request->input('variant');

        $query = BlendingAwal::with([
            'productionBatch:id,po_number,variant',
            'color:id,name,code',
        ])->where(function ($q) {
            $q->whereNull('revisi')->orWhere('revisi', 0);
        });

        $filterMeta = DashboardDateFilter::apply($query, $request, 'created_at', 'today');

        if ($variant) {
            $query->whereHas('productionBatch', function ($q) use ($variant) {
                $q->where('variant', $variant);
            });
        }

        return $query->orderBy('created_at');
    }

    private function transformData($collection)
    {
        return $collection->map(function ($item) {
            return [
                'id'                     => $item->id,
                'production_batch_id'    => $item->production_batch_id,
                'batch_range'            => $item->batch_range,
                'disposition'            => $item->disposition,
                'created_at'             => optional($item->created_at)->toDateTimeString(),
                'nomor_blending'         => $item->nomor_blending,
                'volume'                 => $item->volume,
                'brix'                   => $item->brix,
                'nacl'                   => $item->nacl,
                'bj'                     => $item->bj,
                'visco'                  => $item->visco,
                'aw'                     => $item->aw,
                'organo'                 => $item->organo,
                'aroma'                  => $item->aroma,
                'ph'                     => $item->ph,
                'color_id'               => $item->color_id,
                'color'                  => optional($item->color)->name,
                'adjustment_qty_air'     => $item->adjustment_qty_air,
                'adjustment_qty_garam'   => $item->adjustment_qty_garam,
                'adjustment_qty_caramel' => $item->adjustment_qty_caramel,
                'disposition_remark'     => $item->disposition_remark,
                'revisi'                 => $item->revisi,
                'is_adjustment'          => $item->is_adjustment,
                'updated_at'             => optional($item->updated_at)->toDateTimeString(),
                'not_standard'           => $item->not_standard,
                'created_by'             => $item->created_by,
                'po_number'              => optional($item->productionBatch)->po_number,
                'variant'                => optional($item->productionBatch)->variant,
                'shift'                  => DashboardDateFilter::detectShift($item->created_at),
            ];
        });
    }

    public function analisaBlendingAwal(Request $request)
    {
        $filterMeta = [];
        $blendingAwal = $this->baseQuery($request, $filterMeta)->get();

        return response()->json([
            'blending_awal' => $this->transformData($blendingAwal)->values(),
            'meta'          => [
                'range'         => $filterMeta['range'] ?? 'today',
                'start_date'    => $filterMeta['start_date'] ?? null,
                'end_date'      => $filterMeta['end_date'] ?? null,
                'shift'         => $filterMeta['shift'] ?? null,
                'total_records' => $blendingAwal->count(),
            ],
        ]);
    }

    public function analisaDisposisi(Request $request)
    {
        $filterMeta = [];
        $blendingAwal = $this->baseQuery($request, $filterMeta)->get();

        $withDisposition = $blendingAwal->filter(fn($item) => !empty($item->disposition));
        $dispositions = $withDisposition
            ->groupBy('disposition')
            ->map(fn($g) => $g->count());

        return response()->json([
            'disposition_summary' => $dispositions,
            'total_batches'       => $dispositions->sum(),
            'total_records'       => $blendingAwal->count(),
            'without_disposition' => $blendingAwal->count() - $withDisposition->count(),
            'meta'                => [
                'range'      => $filterMeta['range'] ?? 'today',
                'start_date' => $filterMeta['start_date'] ?? null,
                'end_date'   => $filterMeta['end_date'] ?? null,
                'shift'      => $filterMeta['shift'] ?? null,
            ],
        ]);
    }
}
