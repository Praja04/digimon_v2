<?php

namespace App\Support;

use App\Models\ProductionBatch;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DashboardDateFilter
{
    /**
     * Resolve filter range (7d, 30d, custom) and optional shift (1, 2, 3) when custom.
     *
     * Shift schedule:
     * - Senin–Jumat (& Minggu): 8 jam -> Shift 1 (06:00–14:00), Shift 2 (14:00–22:00), Shift 3 (22:00–06:00 +1 hari)
     * - Sabtu: 5 jam                  -> Shift 1 (06:00–11:00), Shift 2 (11:00–16:00), Shift 3 (16:00–21:00)
     */
    public static function resolve(Request $request, string $defaultRange = 'today'): array
    {
        $range = $request->input('range');
        $startInput = $request->input('start_date');
        $endInput = $request->input('end_date');
        $shiftInput = $request->input('shift');

        if (!$range) {
            $range = ($startInput || $endInput) ? 'custom' : $defaultRange;
        }

        if (!in_array($range, ['today', '7d', '30d', 'custom', 'all'], true)) {
            $range = $defaultRange;
        }

        $shift = ($range === 'custom' && in_array((string) $shiftInput, ['1', '2', '3'], true))
            ? (int) $shiftInput
            : null;

        if ($range === 'all') {
            return [
                'range'      => 'all',
                'start_date' => null,
                'end_date'   => null,
                'shift'      => null,
                'windows'    => [],
            ];
        }

        if ($range === 'today') {
            $start = Carbon::today()->startOfDay();
            $end = Carbon::today()->endOfDay();
        } elseif ($range === '7d') {
            $start = Carbon::today()->subDays(6)->startOfDay();
            $end = Carbon::today()->endOfDay();
        } elseif ($range === '30d') {
            $start = Carbon::today()->subDays(29)->startOfDay();
            $end = Carbon::today()->endOfDay();
        } else {
            if ($startInput && $endInput) {
                $start = Carbon::parse($startInput)->startOfDay();
                $end = Carbon::parse($endInput)->endOfDay();
            } elseif ($startInput) {
                $start = Carbon::parse($startInput)->startOfDay();
                $end = Carbon::parse($startInput)->endOfDay();
            } elseif ($endInput) {
                $start = Carbon::parse($endInput)->startOfDay();
                $end = Carbon::parse($endInput)->endOfDay();
            } else {
                $start = Carbon::today()->subDays(6)->startOfDay();
                $end = Carbon::today()->endOfDay();
            }

            if ($start->gt($end)) {
                [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
            }
        }

        $windows = [];
        if ($shift !== null) {
            $periodEnd = $end->copy()->startOfDay();
            // Batasi maksimal 366 hari agar query shift tetap ringan
            if ($start->diffInDays($periodEnd) > 366) {
                $periodEnd = $start->copy()->addDays(366);
            }

            foreach (CarbonPeriod::create($start->copy()->startOfDay(), $periodEnd) as $day) {
                $windows[] = self::shiftWindowForDate($day, $shift);
            }
        } else {
            $windows[] = [$start, $end];
        }

        return [
            'range'      => $range,
            'start_date' => $start->toDateString(),
            'end_date'   => $end->toDateString(),
            'shift'      => $shift,
            'windows'    => $windows,
        ];
    }

    /**
     * Hitung rentang [start, end) untuk satu tanggal & shift tertentu.
     */
    public static function shiftWindowForDate(Carbon $date, int $shift): array
    {
        $isSaturday = $date->isSaturday();
        $base = $date->copy()->startOfDay();

        if ($isSaturday) {
            return match ($shift) {
                1 => [$base->copy()->setTime(6, 0, 0),  $base->copy()->setTime(11, 0, 0)],
                2 => [$base->copy()->setTime(11, 0, 0), $base->copy()->setTime(16, 0, 0)],
                3 => [$base->copy()->setTime(16, 0, 0), $base->copy()->setTime(21, 0, 0)],
            };
        }

        return match ($shift) {
            1 => [$base->copy()->setTime(6, 0, 0),  $base->copy()->setTime(14, 0, 0)],
            2 => [$base->copy()->setTime(14, 0, 0), $base->copy()->setTime(22, 0, 0)],
            3 => [$base->copy()->setTime(22, 0, 0), $base->copy()->addDay()->setTime(6, 0, 0)],
        };
    }

    /**
     * Deteksi nomor shift (1, 2, 3) dari timestamp created_at.
     * - Sabtu: 5 jam (S1 06:00-11:00, S2 11:00-16:00, S3 16:00-21:00)
     * - Hari lain: 8 jam (S1 06:00-14:00, S2 14:00-22:00, S3 22:00-06:00)
     */
    public static function detectShift(?Carbon $timestamp): ?int
    {
        if (!$timestamp) {
            return null;
        }

        $hour = (int) $timestamp->format('G');

        // Jam 00:00-05:59 termasuk Shift 3 hari sebelumnya (kecuali sebelumnya Sabtu yang selesai 21:00)
        if ($hour < 6) {
            return 3;
        }

        if ($timestamp->isSaturday()) {
            if ($hour < 11) {
                return 1;
            }
            if ($hour < 16) {
                return 2;
            }
            return 3;
        }

        if ($hour < 14) {
            return 1;
        }
        if ($hour < 22) {
            return 2;
        }
        return 3;
    }

    /**
     * Terapkan filter range & shift ke Eloquent query.
     */
    public static function apply(Builder $query, Request $request, string $column = 'created_at', string $defaultRange = 'today'): array
    {
        $resolved = self::resolve($request, $defaultRange);

        if ($resolved['range'] === 'all' || empty($resolved['windows'])) {
            return $resolved;
        }

        if ($resolved['shift'] !== null) {
            $windows = $resolved['windows'];
            $query->where(function ($q) use ($windows, $column) {
                foreach ($windows as [$wStart, $wEnd]) {
                    $q->orWhere(function ($sub) use ($column, $wStart, $wEnd) {
                        $sub->where($column, '>=', $wStart)
                            ->where($column, '<', $wEnd);
                    });
                }
            });
        } else {
            [$start, $end] = $resolved['windows'][0];
            $query->whereBetween($column, [$start, $end]);
        }

        return $resolved;
    }

    /**
     * Ambil daftar variant unik dari production_batches secara dinamis.
     */
    public static function getVariants(): array
    {
        return ProductionBatch::query()
            ->whereNotNull('variant')
            ->where('variant', '!=', '')
            ->distinct()
            ->orderBy('variant')
            ->pluck('variant')
            ->values()
            ->all();
    }
}
