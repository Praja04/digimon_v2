<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Pelarutan1;
use App\Models\Pelarutan2;
use App\Support\DashboardDateFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PelarutanController extends Controller
{
    /**
     * Ambil baris terbaru (revisi tertinggi) per kombinasi (production_batch_id, batch_number, dissolver_number)
     * agar batch yang direvisi tidak terhitung ganda.
     */
    private function deduplicateRevisions(Collection $rows): Collection
    {
        return $rows
            ->groupBy(fn($item) => $item->production_batch_id . '_' . $item->batch_number . '_' . ($item->dissolver_number ?? ''))
            ->flatMap(function (Collection $group) {
                $hasRevision = $group->contains(fn($item) => (int) ($item->revisi ?? 0) > 0);
                if ($hasRevision) {
                    return collect([
                        $group->sortByDesc(fn($item) => [(int) ($item->revisi ?? 0), $item->id])->first()
                    ]);
                }
                return $group;
            })
            ->sortBy('created_at')
            ->values();
    }

    private function baseQuery(string $modelClass, Request $request, array &$filterMeta)
    {
        $variant = $request->input('variant');

        $query = $modelClass::with(['productionBatch:id,po_number,variant'])
            ->select(
                'id',
                'batch_number',
                'dissolver_number',
                'brix',
                'nacl',
                'disposition',
                'revisi',
                'production_batch_id',
                'created_at'
            );

        $filterMeta = DashboardDateFilter::apply($query, $request, 'created_at', 'today');

        if ($variant) {
            $query->whereHas('productionBatch', function ($sub) use ($variant) {
                $sub->where('variant', $variant);
            });
        }

        return $query;
    }

    public function analisaPelarutan(Request $request)
    {
        $filterMeta = [];

        $pelarutan1Rows = $this->baseQuery(Pelarutan1::class, $request, $filterMeta)
            ->orderBy('created_at')
            ->get();
        $pelarutan1Latest = $this->deduplicateRevisions($pelarutan1Rows);

        $pelarutan1Data = $pelarutan1Latest
            ->filter(fn($item) => $item->brix !== null || $item->nacl !== null)
            ->map(function ($item) {
                return [
                    'id'                  => $item->id,
                    'batch_number'        => $item->batch_number,
                    'dissolver_number'    => $item->dissolver_number,
                    'brix'                => is_numeric($item->brix) ? (float) $item->brix : null,
                    'nacl'                => is_numeric($item->nacl) ? (float) $item->nacl : null,
                    'disposition'         => $item->disposition,
                    'revisi'              => $item->revisi,
                    'production_batch_id' => $item->production_batch_id,
                    'po_number'           => optional($item->productionBatch)->po_number,
                    'variant'             => optional($item->productionBatch)->variant,
                    'shift'               => DashboardDateFilter::detectShift($item->created_at),
                    'created_at'          => optional($item->created_at)->toDateTimeString(),
                ];
            })
            ->values();

        $pelarutan2Rows = $this->baseQuery(Pelarutan2::class, $request, $filterMeta)
            ->orderBy('created_at')
            ->get();
        $pelarutan2Latest = $this->deduplicateRevisions($pelarutan2Rows);

        $pelarutan2Data = $pelarutan2Latest
            ->filter(fn($item) => $item->brix !== null || $item->nacl !== null)
            ->map(function ($item) {
                return [
                    'id'                  => $item->id,
                    'batch_number'        => $item->batch_number,
                    'dissolver_number'    => $item->dissolver_number,
                    'brix'                => is_numeric($item->brix) ? (float) $item->brix : null,
                    'nacl'                => is_numeric($item->nacl) ? (float) $item->nacl : null,
                    'disposition'         => $item->disposition,
                    'revisi'              => $item->revisi,
                    'production_batch_id' => $item->production_batch_id,
                    'po_number'           => optional($item->productionBatch)->po_number,
                    'variant'             => optional($item->productionBatch)->variant,
                    'shift'               => DashboardDateFilter::detectShift($item->created_at),
                    'created_at'          => optional($item->created_at)->toDateTimeString(),
                ];
            })
            ->values();

        return response()->json([
            'pelarutan1' => $pelarutan1Data,
            'pelarutan2' => $pelarutan2Data,
            'meta'       => [
                'range'      => $filterMeta['range'] ?? 'today',
                'start_date' => $filterMeta['start_date'] ?? null,
                'end_date'   => $filterMeta['end_date'] ?? null,
                'shift'      => $filterMeta['shift'] ?? null,
                'total_p1'   => $pelarutan1Data->count(),
                'total_p2'   => $pelarutan2Data->count(),
            ],
        ]);
    }

    public function analisaDisposisi(Request $request)
    {
        $filterMeta = [];

        $pelarutan1Rows = $this->baseQuery(Pelarutan1::class, $request, $filterMeta)->get();
        $pelarutan1Latest = $this->deduplicateRevisions($pelarutan1Rows);
        $pelarutan1Dispositions = $pelarutan1Latest
            ->filter(fn($item) => !empty($item->disposition))
            ->groupBy('disposition')
            ->map(fn($group) => $group->count());

        $pelarutan2Rows = $this->baseQuery(Pelarutan2::class, $request, $filterMeta)->get();
        $pelarutan2Latest = $this->deduplicateRevisions($pelarutan2Rows);
        $pelarutan2Dispositions = $pelarutan2Latest
            ->filter(fn($item) => !empty($item->disposition))
            ->groupBy('disposition')
            ->map(fn($group) => $group->count());

        return response()->json([
            'pelarutan1' => $pelarutan1Dispositions,
            'pelarutan2' => $pelarutan2Dispositions,
            'meta'       => [
                'range'             => $filterMeta['range'] ?? 'today',
                'start_date'        => $filterMeta['start_date'] ?? null,
                'end_date'          => $filterMeta['end_date'] ?? null,
                'shift'             => $filterMeta['shift'] ?? null,
                'p1_total'          => $pelarutan1Dispositions->sum(),
                'p1_without_disp'   => $pelarutan1Latest->filter(fn($i) => empty($i->disposition))->count(),
                'p2_total'          => $pelarutan2Dispositions->sum(),
                'p2_without_disp'   => $pelarutan2Latest->filter(fn($i) => empty($i->disposition))->count(),
            ],
        ]);
    }
}
