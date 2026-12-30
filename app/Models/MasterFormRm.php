<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MasterFormRm extends Model
{
    use HasFactory;

    protected $table = 'master_form_rms';

    protected $fillable = [
        'jenis_bahan_id',
        'template_form',
        'no_form',
        'header_form',
        'valid_from',
        'terminated_at',
        'status',
    ];

    protected $casts = [
        'valid_from'    => 'date',
        'terminated_at' => 'date',
        'status'        => 'boolean',
    ];

    public function jenisBahan(): BelongsTo
    {
        return $this->belongsTo(MasterJenisBahan::class, 'jenis_bahan_id');
    }

    /**
     * Resolve form aktif berdasarkan jenis_bahan_id dan tanggal transaksi (valid_from & terminated_at).
     */
    public static function resolveForJenisBahan(?int $jenisBahanId, ?string $tanggal = null): ?self
    {
        if (!$jenisBahanId) {
            return null;
        }

        $targetDate = $tanggal ? date('Y-m-d', strtotime($tanggal)) : now()->toDateString();

        $matched = self::where('jenis_bahan_id', $jenisBahanId)
            ->where(function ($q) use ($targetDate) {
                $q->whereNull('valid_from')
                  ->orWhereDate('valid_from', '<=', $targetDate);
            })
            ->where(function ($q) use ($targetDate) {
                $q->whereNull('terminated_at')
                  ->orWhereDate('terminated_at', '>=', $targetDate);
            })
            ->orderByDesc('status')
            ->orderByDesc('valid_from')
            ->orderByDesc('id')
            ->first();

        if ($matched) {
            return $matched;
        }

        // Fallback ke form aktif terbaru untuk jenis bahan ini
        return self::where('jenis_bahan_id', $jenisBahanId)
            ->where('status', true)
            ->orderByDesc('valid_from')
            ->orderByDesc('id')
            ->first();
    }
}
