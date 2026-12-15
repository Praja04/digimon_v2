<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class MasterStandarRm extends Model
{
    use HasFactory;

    protected $table = 'master_standar_rms';

    protected $fillable = [
        'id_jenis_bahan',
        'jenis_standar',
        'parameter',
        'min_standar',
        'max_standar',
        'target_text',
        'uom',
        'keterangan',
        'status',
    ];

    protected $casts = [
        'min_standar' => 'float',
        'max_standar' => 'float',
        'status'      => 'boolean',
    ];

    public function jenisBahan(): BelongsTo
    {
        return $this->belongsTo(MasterJenisBahan::class, 'id_jenis_bahan');
    }

    /**
     * Kembalikan daftar standar mutu untuk sebuah IdentitasRM.
     * Jika transaksi analisa sudah menyimpan snapshot standar (min/max/target/uom)
     * di `analisa_rm_sample_details`, nilai DB transaksi tersebut diprioritaskan agar
     * histori tidak berubah saat master standar diedit.
     */
    public static function resolveForIdentitas(?int $identitasId, ?int $jenisBahanId): Collection
    {
        $standards = $jenisBahanId
            ? self::where('status', true)
                ->where('id_jenis_bahan', $jenisBahanId)
                ->get()
                ->unique(fn($s) => strtoupper(trim((string) $s->parameter)))
                ->values()
            : collect();

        if (!$identitasId) {
            return $standards;
        }

        $txIds = TransaksiAnalisaRM::where('id_identitas', $identitasId)
            ->orderByRaw("CASE WHEN LOWER(kategori) = 'incoming' THEN 0 ELSE 1 END")
            ->orderBy('id', 'asc')
            ->pluck('id');

        if ($txIds->isEmpty()) {
            return $standards;
        }

        $savedDetails = AnalisaRMSampleDetail::whereIn('transaksi_id', $txIds)
            ->orderBy('id', 'asc')
            ->get();

        if ($savedDetails->isEmpty()) {
            return $standards;
        }

        $snapshotByMasterId = [];
        $snapshotByParamKey = [];

        foreach ($savedDetails as $d) {
            if (!self::hasDetailSnapshot($d)) {
                continue;
            }
            if ($d->master_standar_id && !isset($snapshotByMasterId[$d->master_standar_id])) {
                $snapshotByMasterId[$d->master_standar_id] = $d;
            }
            $paramKey = self::normalizeParamKey($d->parameter);
            if ($paramKey !== '' && !isset($snapshotByParamKey[$paramKey])) {
                $snapshotByParamKey[$paramKey] = $d;
            }
        }

        if (empty($snapshotByMasterId) && empty($snapshotByParamKey)) {
            return $standards;
        }

        $matchedKeys = [];
        $resolved = $standards->map(function (self $std) use ($snapshotByMasterId, $snapshotByParamKey, &$matchedKeys) {
            $paramKey = self::normalizeParamKey($std->parameter);
            $snap = $snapshotByMasterId[$std->id] ?? ($snapshotByParamKey[$paramKey] ?? null);

            if (!$snap) {
                return $std;
            }

            $matchedKeys[$paramKey] = true;
            $copy = clone $std;
            $copy->min_standar = $snap->min_standar !== null ? (float) $snap->min_standar : null;
            $copy->max_standar = $snap->max_standar !== null ? (float) $snap->max_standar : null;
            $copy->target_text = $snap->target_text;
            if ($snap->uom !== null && $snap->uom !== '') {
                $copy->uom = $snap->uom;
            }
            if ($snap->jenis_standar !== null && $snap->jenis_standar !== '') {
                $copy->jenis_standar = $snap->jenis_standar;
            }
            return $copy;
        })->values();

        foreach ($snapshotByParamKey as $pKey => $snap) {
            if (isset($matchedKeys[$pKey]) || !$snap->master_standar_id) {
                continue;
            }
            $virtual = new self();
            $virtual->id = $snap->master_standar_id;
            $virtual->id_jenis_bahan = $jenisBahanId;
            $virtual->jenis_standar = $snap->jenis_standar ?: (($snap->min_standar !== null || $snap->max_standar !== null) ? 'kuanti' : 'kuali');
            $virtual->parameter = $snap->parameter;
            $virtual->min_standar = $snap->min_standar !== null ? (float) $snap->min_standar : null;
            $virtual->max_standar = $snap->max_standar !== null ? (float) $snap->max_standar : null;
            $virtual->target_text = $snap->target_text;
            $virtual->uom = $snap->uom;
            $virtual->status = true;
            $resolved->push($virtual);
        }

        return $resolved;
    }

    public static function hasDetailSnapshot(AnalisaRMSampleDetail $d): bool
    {
        return $d->min_standar !== null
            || $d->max_standar !== null
            || ($d->target_text !== null && $d->target_text !== '')
            || ($d->jenis_standar !== null && $d->jenis_standar !== '');
    }

    public static function normalizeParamKey(?string $param): string
    {
        $clean = strtoupper(preg_replace('/[^a-z0-9]/i', '', (string) $param));
        if ($clean === 'KA' || $clean === 'KADARAIR') return 'KADARAIR';
        if ($clean === 'NACL') return 'NACL';
        if ($clean === 'GW' || $clean === 'GROSSWEIGHT') return 'GROSSWEIGHT';
        if ($clean === 'BJ' || $clean === 'BERATJENIS') return 'BERATJENIS';
        return $clean;
    }
}
