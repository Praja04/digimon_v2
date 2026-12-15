<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonitoringStorageSample extends Model
{
    protected $table = 'monitoring_storage_samples';

    protected $guarded = [];

    protected $casts = [
        'is_adjustment' => 'boolean',
        'not_standard' => 'boolean',
        'volume_drain' => 'float',
        'drained_at' => 'datetime',
        'scanned_kimia_at' => 'datetime',
        'scanned_mikro_at' => 'datetime',
    ];

    public function master()
    {
        return $this->belongsTo(MonitoringStorageMaster::class, 'monitoring_storage_master_id');
    }

    public function kimiaAnalysis()
    {
        return $this->hasOne(MonitoringStorageKimiaAnalysis::class, 'monitoring_storage_sample_id');
    }

    public function mikroAnalysis()
    {
        return $this->hasOne(MonitoringStorageMikroAnalysis::class, 'monitoring_storage_sample_id');
    }

    public function additionalBatches()
    {
        return $this->hasMany(MonitoringStorageKimiaRelation::class, 'monitoring_storage_kimia_id');
    }

    /**
     * Convenience accessors so existing Blade/JSON properties read cleanly from master & analysis.
     */
    public function getProductionBatchIdAttribute()
    {
        return $this->master?->production_batch_id;
    }

    public function getMonitoringPasteurisasiIdAttribute()
    {
        return $this->master?->monitoring_pasteurisasi_id;
    }

    public function getBatchRangeAttribute()
    {
        return $this->master?->batch_range;
    }

    public function getSplitKeAttribute()
    {
        return $this->master?->split_ke ?? 1;
    }

    public function getNomorBlendingAttribute()
    {
        return $this->master?->nomor_blending;
    }

    public function getStorageAttribute()
    {
        return $this->master?->storage;
    }

    public function getVolumeAttribute()
    {
        return $this->master?->volume;
    }

    public function getProductionBatchAttribute()
    {
        return $this->master?->productionBatch;
    }
}
