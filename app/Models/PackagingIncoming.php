<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackagingIncoming extends Model
{
    protected $table = 'packaging_incomings';

    protected $fillable = [
        'no_spb',
        'jenis_incoming_id',
        'supplier_id',
        'jenis_material_id',
        'uom_id',
        'sampling_status_id',
        'mid',
        'no_mobil',
        'tanggal_kedatangan',
        'exp_date',
        'jam_kedatangan',
        'waktu_sampling',
        'jumlah',
        'jumlah_sampel',
        'no_batch',
        'keterangan',
        'created_by',
    ];

    protected $casts = [
        'tanggal_kedatangan' => 'date',
        'exp_date' => 'date',
        'waktu_sampling' => 'datetime',
        'jumlah' => 'decimal:2',
        'jumlah_sampel' => 'integer',
    ];

    public function jenisIncoming()
    {
        return $this->belongsTo(
            JenisIncoming::class,
            'jenis_incoming_id'
        );
    }

    public function supplier()
    {
        return $this->belongsTo(
            Supplier::class,
            'supplier_id'
        );
    }

    public function jenisMaterial()
    {
        return $this->belongsTo(
            JenisMaterial::class,
            'jenis_material_id'
        );
    }

    public function uom()
    {
        return $this->belongsTo(
            Uom::class,
            'uom_id'
        );
    }

    public function samplingStatus()
    {
        return $this->belongsTo(
            SamplingStatus::class,
            'sampling_status_id'
        );
    }

    public function packagingInnerOuterSampling()
    {
        return $this->hasOne(
            PackagingInnerOuterSampling::class,
            'packaging_incoming_id'
        );
    }

    public function packagingInnerOuterSamplingDraft()
    {
        return $this->hasOne(
            PackagingInnerOuterSamplingDraft::class,
            'packaging_incoming_id'
        );
    }

    public function packagingPouchSampling()
    {
        return $this->hasOne(
            PackagingPouchSampling::class,
            'packaging_incoming_id'
        );
    }

    public function packagingPouchSamplingDraft()
    {
        return $this->hasOne(
            PackagingPouchSamplingDraft::class,
            'packaging_incoming_id'
        );
    }

    public function packagingKartonSampling()
    {
        return $this->hasOne(
            PackagingKartonSampling::class,
            'packaging_incoming_id'
        );
    }

    public function packagingKartonSamplingDraft()
    {
        return $this->hasOne(
            PackagingKartonSamplingDraft::class,
            'packaging_incoming_id'
        );
    }

    public function kartonBct()
    {
        return $this->hasOne(
            PackagingKartonBct::class,
            'packaging_incoming_id'
        );
    }

    public function samplingCheck()
    {
        return $this->hasOne(
            PackagingSamplingCheck::class,
            'packaging_incoming_id'
        );
    }
}