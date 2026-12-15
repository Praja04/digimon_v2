<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackagingSamplingCheck extends Model
{
    protected $table = 'packaging_sampling_checks';

    protected $fillable = [
        'packaging_incoming_id',
        // Kondisi Mobil
        'mobil_completed_at',
        'mobil_by',
        'mobil_bersih',
        'mobil_ket_bersih',
        'mobil_kering',
        'mobil_ket_kering',
        'mobil_benda_asing',
        'mobil_ket_benda_asing',
        'mobil_berbau',
        'mobil_ket_berbau',
        'mobil_cacat',
        'mobil_ket_cacat',
        'mobil_segel',
        'mobil_ket_segel',
        // Dokumen
        'dokumen_completed_at',
        'dokumen_by',
        'dok_coa',
        'dok_surat_jalan',
        'dok_packing_list',
        'dok_identitas_kemasan',
        'dok_logo_halal',
        'dok_matriks_bahan',
        // Kemasan
        'kemasan_completed_at',
        'kemasan_by',
        'kem_rusak',
        'kem_qty_rusak',
        'kem_ket_rusak',
        'kem_kotor',
        'kem_qty_kotor',
        'kem_ket_kotor',
        'kem_aroma',
        'kem_qty_aroma',
        'kem_ket_aroma',
        'kem_basah',
        'kem_qty_basah',
        'kem_ket_basah',
        'kem_campuran',
        'kem_qty_campuran',
        'kem_ket_campuran',
    ];

    protected $casts = [
        'mobil_completed_at'   => 'datetime',
        'dokumen_completed_at' => 'datetime',
        'kemasan_completed_at' => 'datetime',
        'kem_qty_rusak'        => 'float',
        'kem_qty_kotor'        => 'float',
        'kem_qty_aroma'        => 'float',
        'kem_qty_basah'        => 'float',
        'kem_qty_campuran'     => 'float',
    ];

    public function packagingIncoming()
    {
        return $this->belongsTo(PackagingIncoming::class, 'packaging_incoming_id');
    }

    /**
     * Ringkasan catatan temuan Kondisi Mobil (untuk field "Catatan" di form dokumen).
     */
    public function getMobilCatatanTextAttribute(): string
    {
        $items = [
            'Bersih'                => [$this->mobil_bersih, $this->mobil_ket_bersih],
            'Kering'                => [$this->mobil_kering, $this->mobil_ket_kering],
            'Tidak Ada Benda Asing' => [$this->mobil_benda_asing, $this->mobil_ket_benda_asing],
            'Tidak Berbau'          => [$this->mobil_berbau, $this->mobil_ket_berbau],
            'Tidak Cacat / Bolong'  => [$this->mobil_cacat, $this->mobil_ket_cacat],
            'Segel Container'       => [$this->mobil_segel, $this->mobil_ket_segel],
        ];

        $notes = [];
        foreach ($items as $label => [$val, $ket]) {
            if ($val === 'no') {
                $notes[] = $ket ? "{$label}: {$ket}" : "{$label}: Tidak sesuai";
            }
        }

        return count($notes) > 0 ? implode('; ', $notes) : '-';
    }

    /**
     * Kesimpulan Kondisi Mobil: "Sesuai" jika semua diisi "yes", "Tidak Sesuai" jika ada "no".
     */
    public function getMobilKesimpulanAttribute(): string
    {
        if (!$this->mobil_completed_at) {
            return '-';
        }
        $vals = [
            $this->mobil_bersih,
            $this->mobil_kering,
            $this->mobil_benda_asing,
            $this->mobil_berbau,
            $this->mobil_cacat,
            $this->mobil_segel,
        ];
        return in_array('no', $vals, true) ? 'Tidak Sesuai' : 'Sesuai';
    }

    /**
     * Ringkasan catatan temuan Sampling Kemasan (ditarik ke bagian "Catatan" pada form dokumen).
     */
    public function getKemasanCatatanTextAttribute(): string
    {
        $items = [
            'Rusak / Sobek' => [$this->kem_rusak, $this->kem_qty_rusak, $this->kem_ket_rusak],
            'Kotor'         => [$this->kem_kotor, $this->kem_qty_kotor, $this->kem_ket_kotor],
            'Aroma'         => [$this->kem_aroma, $this->kem_qty_aroma, $this->kem_ket_aroma],
            'Basah'         => [$this->kem_basah, $this->kem_qty_basah, $this->kem_ket_basah],
            'Campuran'      => [$this->kem_campuran, $this->kem_qty_campuran, $this->kem_ket_campuran],
        ];

        $notes = [];
        foreach ($items as $label => [$val, $qty, $ket]) {
            if ($val === 'yes') {
                $parts = [];
                if ($qty !== null && (float) $qty > 0) {
                    $qtyFmt = fmod((float) $qty, 1.0) == 0.0
                        ? number_format((float) $qty, 0, ',', '.')
                        : number_format((float) $qty, 2, ',', '.');
                    $parts[] = "{$qtyFmt} pcs/roll";
                }
                if ($ket && trim($ket) !== '') {
                    $parts[] = trim($ket);
                }
                $notes[] = count($parts) > 0
                    ? "{$label} (" . implode(' - ', $parts) . ")"
                    : $label;
            }
        }

        return implode('; ', $notes);
    }
}
