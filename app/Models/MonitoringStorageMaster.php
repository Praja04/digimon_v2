<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonitoringStorageMaster extends Model
{
    protected $table = 'monitoring_storage_masters';

    protected $guarded = [];

    protected $casts = [
        'split_ke' => 'integer',
        'volume' => 'float',
    ];

    public function productionBatch()
    {
        return $this->belongsTo(ProductionBatch::class);
    }

    public function samples()
    {
        return $this->hasMany(MonitoringStorageSample::class, 'monitoring_storage_master_id')
            ->orderBy('id', 'asc');
    }

    public function latestSample()
    {
        return $this->hasOne(MonitoringStorageSample::class, 'monitoring_storage_master_id')
            ->latestOfMany('id');
    }
}
